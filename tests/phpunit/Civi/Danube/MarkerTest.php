<?php

namespace Civi\Danube;

use Civi\Test\HeadlessInterface;
use Civi\Test\TransactionalInterface;
use CRM_Danube_ExtensionUtil as E;
use PHPUnit\Framework\TestCase;

/**
 * @group headless
 */
class MarkerTest extends TestCase implements HeadlessInterface, TransactionalInterface {

  public function setUpHeadless(): \Civi\Test\CiviEnvBuilder {
    return \Civi\Test::headless()
      ->install(['riverlea'])
      ->installMe(__DIR__)
      ->apply();
  }

  public function testNoMarkerWithoutSettings(): void {
    $this->assertNull($this->getMarker());
  }

  public static function markerProvider(): array {
    return [
      'production' => ['AT', '', 'Austria', 'danube-flag danube-flag-at', 'Austria', 'danube-marker-label-hidden'],
      'staging' => ['AT', 'stg', 'stg', 'danube-flag danube-flag-at', 'Austria · stg', NULL],
      'several countries' => ['CEE', 'TEST', 'TEST', 'danube-flag danube-flag-cee', 'Central and Eastern Europe · TEST', NULL],
      'label only' => ['', ' dev3 ', 'dev3', NULL, 'dev3', NULL],
      'unknown country' => ['XX', 'TEST', 'TEST', NULL, 'TEST', NULL],
      'markup in label' => ['HU', '"><b>x', '"><b>x', 'danube-flag danube-flag-hu', 'Hungary · &quot;&gt;&lt;b&gt;x', NULL],
    ];
  }

  /**
   * @dataProvider markerProvider
   */
  public function testMarker(string $country, string $environment, string $label, ?string $icon, string $title, ?string $class): void {
    \Civi::settings()->set('danube_country', $country);
    \Civi::settings()->set('danube_environment_label', $environment);
    $marker = $this->getMarker();
    $this->assertSame($label, $marker['label']);
    $this->assertSame($icon, $marker['icon']);
    $this->assertSame($title, $marker['attr']['title']);
    $this->assertSame($class, $marker['attr']['class'] ?? NULL);
  }

  public function testEveryCountryHasAFlag(): void {
    $css = file_get_contents(E::path('css/marker.css'));
    foreach (array_keys(Marker::getCountries()) as $country) {
      $this->assertStringContainsString('.danube-flag-' . strtolower($country) . ' {', $css);
    }
  }

  public function testSettingChangeRebuildsMenu(): void {
    $cid = 1;
    $key = \CRM_Core_BAO_Navigation::getCacheKey($cid);
    \Civi::settings()->set('danube_environment_label', 'stg');
    $this->assertNotSame($key, $newKey = \CRM_Core_BAO_Navigation::getCacheKey($cid));
    \Civi::settings()->set('danube_country', 'PL');
    $this->assertNotSame($newKey, \CRM_Core_BAO_Navigation::getCacheKey($cid));
  }

  /**
   * Returns the marker's attributes from the menu tree after the menu hooks.
   */
  private function getMarker(): ?array {
    $menu = \CRM_Core_BAO_Navigation::buildNavigationTree();
    \CRM_Utils_Hook::navigationMenu($menu);
    foreach ($menu as $item) {
      if ($item['attributes']['name'] === 'danube_marker') {
        return $item['attributes'];
      }
    }
    return NULL;
  }

}

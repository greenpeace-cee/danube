<?php

namespace Civi\Danube;

use Civi\Test\HeadlessInterface;
use Civi\Test\TransactionalInterface;
use CRM_Danube_ExtensionUtil as E;
use PHPUnit\Framework\TestCase;

/**
 * @group headless
 */
class StreamTest extends TestCase implements HeadlessInterface, TransactionalInterface {

  public function setUpHeadless(): \Civi\Test\CiviEnvBuilder {
    return \Civi\Test::headless()
      ->install(['riverlea'])
      ->installMe(__DIR__)
      ->apply();
  }

  public function testStreamRendersThamesWithOurStyles(): void {
    $this->assertArrayHasKey('danube', \Civi::service('themes')->getAvailable());

    foreach (['light', 'dark'] as $mode) {
      $css = \Civi\Api4\RiverleaStream::render(FALSE)
        ->addWhere('name', '=', 'danube')
        ->setDarkMode($mode)
        ->execute()->single()['content'];
      $thames = strpos($css, 'Name: Thames;');
      $ours = strpos($css, file_get_contents(E::path('css/danube.css')));
      $this->assertNotFalse($thames, "Thames styles ($mode)");
      $this->assertNotFalse($ours, "Danube styles ($mode)");
      $this->assertGreaterThan($thames, $ours, "Danube styles follow Thames ($mode)");
      $lastThamesFile = strrpos($css, ' file: _');
      $this->assertGreaterThan($lastThamesFile, strrpos($css, '--crm-accordion-body-bg-color: var(--crm-form-block-bg-color);'), "Variables follow the last Thames file ($mode)");
    }
  }

}

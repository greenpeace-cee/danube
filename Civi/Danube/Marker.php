<?php

namespace Civi\Danube;

use CRM_Danube_ExtensionUtil as E;

/**
 * Menu bar item that shows the site's country and, outside production, its
 * environment.
 */
class Marker {

  public const MENU_NAME = 'danube_marker';

  public static function getCountries(): array {
    return [
      'AT' => E::ts('Austria'),
      'HU' => E::ts('Hungary'),
      'PL' => E::ts('Poland'),
      'CEE' => E::ts('Central and Eastern Europe'),
    ];
  }

  /**
   * Adds the marker as a top-level menu item.
   */
  public static function alterMenu(array &$menu): void {
    $item = self::getMenuItem();
    if ($item) {
      $menu[] = ['attributes' => $item];
    }
  }

  /**
   * Adds the marker's styles to pages with the menu bar.
   */
  public static function alterBundle(\CRM_Core_Resources_Bundle $bundle): void {
    if ($bundle->name === 'coreResources' && self::getMenuItem()) {
      $bundle->addStyleFile(E::LONG_NAME, 'css/marker.css');
    }
  }

  /**
   * Rebuilds the cached menu after a marker setting has changed.
   */
  public static function onChange(): void {
    \Civi::rebuild(['navigation' => TRUE])->execute();
  }

  /**
   * Returns the menu item's attributes, or NULL if no marker setting is set.
   */
  private static function getMenuItem(): ?array {
    $countries = self::getCountries();
    $country = (string) \Civi::settings()->get('danube_country');
    $countryName = $countries[$country] ?? '';
    $environment = trim((string) \Civi::settings()->get('danube_environment_label'));
    if ($countryName === '' && $environment === '') {
      return NULL;
    }
    $attr = ['title' => implode(' · ', array_filter([$countryName, $environment], 'strlen'))];
    if ($environment === '') {
      // The country name is read by screen readers only; sighted users see the flag.
      $attr['class'] = 'danube-marker-label-hidden';
    }
    // The menu bar inserts attr values into its markup as they are.
    $attr = array_map(fn($value) => htmlspecialchars($value, ENT_QUOTES), $attr);
    return [
      'name' => self::MENU_NAME,
      'label' => $environment === '' ? $countryName : $environment,
      'icon' => $countryName === '' ? NULL : 'danube-flag danube-flag-' . strtolower($country),
      'weight' => 2,
      'active' => 1,
      'attr' => $attr,
    ];
  }

}

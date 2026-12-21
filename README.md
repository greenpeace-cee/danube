# Danube
This is an [extension for CiviCRM](https://docs.civicrm.org/sysadmin/en/latest/customize/extensions/), licensed under [AGPL-3.0](LICENSE.txt).

Danube is a [Riverlea](https://docs.civicrm.org/dev/en/latest/framework/theme/riverlea/) stream: core's Thames stream with a few adjustments. It
also adds a marker for the site's country and environment to the menu bar.

## Requirements

- CiviCRM 6.21 or newer, with the Riverlea extension (part of core)
- PHP 8.5

## Configuration

Select "Danube" as the backend and frontend theme in Display Preferences, or with
`cv setting:set theme_backend=danube theme_frontend=danube`.

Marker settings:

- `danube_country`: shows a flag (`AT`, `HU`, `PL`) or a badge (`CEE`).
- `danube_environment_label`: a short label for test and staging sites, e.g. `STG`. Leave it empty on production.

Give test and staging sites another menu bar colour with core's `menubar_color` setting. Without either marker
setting, the menu bar shows no marker. The marker works with any theme.

Switch the theme before uninstalling Danube: uninstalling removes the stream, and CiviCRM falls back to Greenwich.

## Styles

The stream uses Thames' files from core. Danube's own CSS is in `css/danube.css` and its variables are in
`managed/RiverleaStream_Danube.mgd.php`. Changes apply on the next cache flush.

## Development

Run the tests with `CIVICRM_UF=UnitTests phpunit9`.

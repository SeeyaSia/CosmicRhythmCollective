# Drupal Canvas

The Drupal Canvas module will 1) enable site builders without Drupal
experience to easily theme and build their entire website using only their
browser, without the need to write code beyond basic HTML, CSS, and templating
markup (e.g., Twig) AND 2) it will enable content creators to and compose
content on any part of the page without relying on developers.

## Requirements

This module requires the core Media and Media Library modules to support images.

## Trying Drupal Canvas

If you want to test Drupal Canvas (Canvas for short) you can try [phenaproxima/canvas-demo](https://github.com/phenaproxima/canvas-demo). This repository has a profile with everything ready to install. Follow the instructions there and you should be ready to test in a couple of steps.

## Installation

See the [CONTRIBUTING.md](CONTRIBUTING.md) steps to install.

## Configuration

See the [CONTRIBUTING.md](CONTRIBUTING.md) steps for configuration.

Optionally, you can install the [Starshot Demo Design System](https://www.drupal.org/community-initiatives/starshot-demo-design-system/sdds-development-guide)
which provides additional components for testing.

## Canvas fields on content types (with our enhancements)

This workflow uses our feature branches to put Canvas fields into content templates and edit them per piece of content.

1. **Add the field.** On the content type, add a new field of type **Canvas** (and save the form).
2. **Expose a slot in the content template.** In the content template, add a wrapper component in the layout (nested or stand-alone). Right‑click that wrapper and choose **Expose This Slot**. In the dialog, select the Canvas field you created. That slot is now backed by that field, so the canvas field is rendered inside the wrapper.  
   _Relevant: `local/feat/expose-slot-dialog-ui`, `local/feat/active-exposed-slots`, `local/feat/auto-provision-slot-fields`._
3. **Edit canvas per content.** When editing a single piece of content of that type, use either:
   - The **Layout** tab on the node (if enabled), or  
   - The Canvas field’s edit controls in the node form (component tree / field widget).  
   The editor opens with the content template’s structure present but locked; you edit only the Canvas field(s) for that content.  
   _Relevant: `local/feat/entity-layout-tab`, `local/feat/field-widget-component-tree`, `local/feat/per-content-editing-backend`, `local/feat/per-content-editing-frontend`._

## Our enhancements

This fork adds and fixes the following. Branches are on `origin` under the `local/` prefix.

### Features (`local/feat/*`)

| Branch | Description |
|--------|-------------|
| `local/feat/active-exposed-slots` | Track and expose active slot state for components. |
| `local/feat/auto-provision-slot-fields` | Automatically provision slot fields when needed. |
| `local/feat/canvas-fields-api` | API for Canvas field definitions and handling. |
| `local/feat/entity-layout-tab` | Entity layout configuration via a dedicated tab. |
| `local/feat/expose-slot-dialog-ui` | UI dialog for exposing/configuring slots. |
| `local/feat/field-widget-component-tree` | Component tree representation in the field widget. |
| `local/feat/generalize-content-api` | Generalized content API for Canvas entities. |
| `local/feat/merged-component-tree` | Merged/simplified component tree representation. |
| `local/feat/per-content-editing-backend` | Backend support for per-content editing. |
| `local/feat/per-content-editing-frontend` | Frontend UI for per-content editing. |

### Fixes (`local/fix/*`)

| Branch | Description |
|--------|-------------|
| `local/fix/access-check-graceful-403` | Graceful 403 handling in access checks. |
| `local/fix/autosave-revision-ordering` | Correct revision ordering for autosave. |
| `local/fix/computed-url-optional-field` | Computed URL when optional field is missing. |
| `local/fix/hydration-orphan-parent` | Hydration when parent is missing/orphaned. |
| `local/fix/optional-field-mapping` | Field mapping for optional fields. |
| `local/fix/preview-empty-optional-props` | Preview with empty optional properties. |
| `local/fix/validator-scoped-parent` | Validator scoping to correct parent context. |
| `local/fix/viewbuilder-label-field` | View builder label field handling. |

# OSU Endophyte

Custom Drupal module for the Oregon State University Endophyte Service Lab
(`endophyte.emt.oregonstate.edu`), which tests grass and seed samples for
endophyte alkaloids — ergovaline, lolitrem B, ergot and pellet assays.

## What it provides

- **Sample workflow** — a `state_machine` workflow (`osu_endophyte.workflows.yml`)
  with a guard (`src/Guard/SampleGuard.php`) that decides which transitions a
  given role may apply, and a transition subscriber that reacts once one lands.
- **Test certificates** — `src/Controller/TestCertificate.php` renders the
  signed PDF a client receives (`/node/NID/certificate/TEST`). The certificate
  is styled by `assets/test_certificate.css`, handed to the PDF builder
  directly, so it does not depend on the active theme.
- **Sample tracker** — `src/Controller/SampleTracker.php` renders the page a
  client prints and ships with a sample (`/node/NID/tracker`), with a QR code
  that leads back to the sample.
- **PDF output** — `src/Pdf/PdfBuilder.php` (service `osu_endophyte.pdf`)
  turns those two HTML documents into PDF with the mPDF library. Page setup
  (A4, DejaVu Sans 12pt, margins) is fixed in that class. Both routes require
  view access to the sample.
- **Dashboard** — controller and template for the lab's day-to-day queue.
- **Lab statistics block** — `src/Plugin/Block/LabStatsBlock.php`.
- **Site styling** — `assets/site.css`, attached on Manzanita pages: test
  colours, sample listings, dashboard, sample form, accounting report.
- **Validation constraints** — sample status and sample test constraints that
  keep a sample's paragraphs consistent with its workflow state.

## Requirements

Declared in `osu_endophyte.info.yml`: `state_machine`, `computed_field` and
`auto_entitylabel`. Declared in `composer.json`: the `mpdf/mpdf` and
`tecnickcom/tc-lib-barcode` libraries.

## Installation

Installed through Composer as part of the `osu_cas` platform, into the site
directory rather than the shared module tree:

```
docroot/sites/endophyte.emt.oregonstate.edu/modules/custom/osu_endophyte
```

See the platform's `composer.json` `installer-paths` for the entry that places
it there.

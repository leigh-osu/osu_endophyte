<?php

namespace Drupal\osu_endophyte\Pdf;

use Drupal\Core\File\FileSystemInterface;
use Mpdf\HTMLParserMode;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;
use Symfony\Component\HttpFoundation\Response;

/**
 * Turns the lab's HTML documents (sample tracker, test certificates) into PDF.
 *
 * Uses the mPDF library directly. The page setup below is the one the site
 * ran with under the PDF using mPDF module, so documents come out the same:
 * the certificate and tracker templates and assets/test_certificate.css were
 * written against it.
 */
class PdfBuilder {

  /**
   * Page setup shared by every document.
   */
  protected const PAGE = [
    'format' => 'A4',
    'default_font' => 'dejavusans',
    'default_font_size' => 12,
    'margin_top' => 15,
    'margin_right' => 10,
    'margin_bottom' => 10,
    'margin_left' => 10,
    'margin_header' => 9,
    'margin_footer' => 9,
    'dpi' => 96,
    'img_dpi' => 96,
  ];

  public function __construct(protected FileSystemInterface $fileSystem) {}

  /**
   * Renders HTML to a PDF document.
   *
   * @param string $html
   *   The document body.
   * @param array $options
   *   Optional: 'title' and 'author' (document properties) and 'css' (a
   *   stylesheet's contents, applied before the body).
   *
   * @return string
   *   The PDF file's contents.
   *
   * @throws \Mpdf\MpdfException
   */
  public function render(string $html, array $options = []): string {
    $mpdf = new Mpdf(static::PAGE + [
      // mPDF writes font and image caches here; its default is inside vendor.
      'tempDir' => $this->fileSystem->getTempDirectory(),
    ]);
    if (!empty($options['title'])) {
      $mpdf->SetTitle($options['title']);
    }
    if (!empty($options['author'])) {
      $mpdf->SetAuthor($options['author']);
    }
    if (!empty($options['css'])) {
      $mpdf->WriteHTML($options['css'], HTMLParserMode::HEADER_CSS);
    }
    $mpdf->WriteHTML($html, HTMLParserMode::HTML_BODY);
    return $mpdf->Output('', Destination::STRING_RETURN);
  }

  /**
   * Renders HTML to a PDF and wraps it in a response the browser displays.
   *
   * @param string $html
   *   The document body.
   * @param string $filename
   *   The name offered when the reader saves the document, with extension.
   * @param array $options
   *   See render(). 'title' defaults to the filename without its extension.
   *
   * @return \Symfony\Component\HttpFoundation\Response
   *   An uncacheable application/pdf response.
   *
   * @throws \Mpdf\MpdfException
   */
  public function response(string $html, string $filename, array $options = []): Response {
    $options += ['title' => preg_replace('/\.pdf$/i', '', $filename)];
    $pdf = $this->render($html, $options);
    $response = new Response($pdf);
    $response->headers->set('Content-Type', 'application/pdf');
    $response->headers->set('Content-Disposition', $response->headers->makeDisposition('inline', $filename, preg_replace('/[^\x20-\x7e]|[%\/\\\\]/', '_', $filename)));
    $response->headers->set('Content-Length', (string) strlen($pdf));
    // Results change (a test can be re-certified): never serve a stored copy.
    $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
    return $response;
  }

}

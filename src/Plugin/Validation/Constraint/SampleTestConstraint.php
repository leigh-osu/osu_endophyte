<?php

namespace Drupal\osu_endophyte\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Constraint as SymfonyConstraint;

/**
 * Checks that the Sample has at least one attached Test.
 */
#[Constraint(
  id: 'SampleTest',
  label: new TranslatableMarkup('SampleTest', [], ['context' => 'Validation']),
  type: 'string',
)]
class SampleTestConstraint extends SymfonyConstraint {

  // The message that will be shown if there is not a test selected.
  public $noTest = 'A Sample must have at least one test selected before it can be entered.';

}

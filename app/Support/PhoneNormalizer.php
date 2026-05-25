<?php

namespace App\Support;

/**
 * Normalise un numéro de téléphone vers le format international E.164
 * avec le préfixe Côte d'Ivoire par défaut.
 *
 * IMPORTANT : en Côte d'Ivoire (plan de numérotation 2021),
 * le "0" de tête est CONSERVÉ dans le format international.
 *
 *   "07 07 07 07 07"   → "+2250707070707"
 *   "0707070707"       → "+2250707070707"
 *   "+2250707070707"   → "+2250707070707"
 *   "2250707070707"    → "+2250707070707"
 */
class PhoneNormalizer
{
    public static function normalize(?string $raw, string $defaultCountryCode = '225'): ?string
    {
        if (! $raw) {
            return null;
        }

        // Retire tous les caractères non chiffres sauf le +
        $clean = preg_replace('/[^\d+]/', '', $raw);

        if ($clean === null || $clean === '') {
            return null;
        }

        // Déjà au format international
        if (str_starts_with($clean, '+')) {
            return $clean;
        }

        // Commence par l'indicatif pays sans + (ex: "2250707070707")
        if (str_starts_with($clean, $defaultCountryCode)) {
            return '+' . $clean;
        }

        // Format local CI (10 chiffres avec 0 de tête) : on garde le 0,
        // contrairement à la France où on le retire.
        return '+' . $defaultCountryCode . $clean;
    }
}

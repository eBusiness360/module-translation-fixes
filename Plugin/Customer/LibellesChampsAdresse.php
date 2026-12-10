<?php
/**
 * maxcode/module-translation-fixes — MIT, Copyright (c) 2026 eBusiness360 – Maxime LESGUILLIER.
 */
declare(strict_types=1);

namespace Maxcode\TranslationFixes\Plugin\Customer;

use Magento\Customer\Model\Address\CompositeValidator;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Phrase;

/**
 * Les validateurs d'adresse du cœur (Validator\General, Validator\Country)
 * signalent un champ manquant par __('"%fieldName" is required. Enter and try
 * again.', ['fieldName' => 'street']) : le client lit le CODE de l'attribut
 * (« street », « city », « telephone »…). Le gabarit est traduit avant que le
 * code n'y soit inséré : aucun CSV ne peut donc traduire le nom du champ.
 *
 * On remplace le code par le libellé de l'attribut d'adresse client (libellé
 * de la boutique s'il existe, sinon libellé par défaut), passé par __() pour
 * que les packs de langue le traduisent (« Street Address » → « Adresse »).
 * Un code inconnu est laissé tel quel.
 */
final class LibellesChampsAdresse
{
    /** Codes employés par les validateurs qui diffèrent du code d'attribut. */
    private const CODES = [
        'countryId' => 'country_id',
        'regionId' => 'region_id',
    ];

    public function __construct(private readonly EavConfig $eavConfig)
    {
    }

    public function afterValidate(CompositeValidator $subject, mixed $result): mixed
    {
        if (!is_array($result)) {
            return $result;
        }

        foreach ($result as $index => $erreur) {
            if (!$erreur instanceof Phrase || $erreur->getText() !== InputException::REQUIRED_FIELD) {
                continue;
            }
            $arguments = $erreur->getArguments();
            $code = $arguments['fieldName'] ?? null;
            if (!is_string($code)) {
                continue;
            }
            $libelle = $this->libelle(self::CODES[$code] ?? $code);
            if ($libelle !== null) {
                $arguments['fieldName'] = $libelle;
                $result[$index] = new Phrase($erreur->getText(), $arguments);
            }
        }

        return $result;
    }

    private function libelle(string $code): ?string
    {
        try {
            $attribut = $this->eavConfig->getAttribute('customer_address', $code);
        } catch (\Throwable) {
            return null;
        }
        if (!$attribut || !$attribut->getId()) {
            return null;
        }
        $libelle = (string) ($attribut->getStoreLabel() ?: $attribut->getFrontendLabel());

        return $libelle === '' ? null : (string) new Phrase($libelle);
    }
}

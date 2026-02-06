<?php

namespace Chat;

class BotLogic
{
    private $faqs;

    public function __construct($faqs)
    {
        $this->faqs = $faqs;
    }

    /**
     * Normalizes text: lowercase, removes accents and special chars.
     */
    private function normalize($text)
    {
        $text = mb_strtolower($text, 'UTF-8');
        // Basic accent removal
        $unwanted = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
            'ñ' => 'n', 'Ñ' => 'n'
        ];
        $text = strtr($text, $unwanted);
        // Remove everything that is not a letter, number or space
        return preg_replace('/[^a-z0-9\s]/', '', $text);
    }

    /**
     * Finds the best matching answer for the user input.
     */
    public function findAnswer($userMessage)
    {
        $normalizedMessage = $this->normalize($userMessage);
        $words = explode(' ', $normalizedMessage);

        // Simple scoring system could be implemented here, but for now we look for direct keyword presence.
        // We will return the matching valid FAQ that hits the first keyword.

        foreach ($this->faqs as $faq) {
            foreach ($faq['keywords'] as $keyword) {
                // Check if keyword exists in the message (partial string match or token match)
                // For better accuracy, we check if the keyword is contained in the normalized message
                if (strpos($normalizedMessage, $keyword) !== false) {
                    return $faq['answer'];
                }
            }
        }

        return "Lo siento, no tengo información sobre eso en mis registros. ¿Podrías intentar preguntar de otra forma?";
    }
}
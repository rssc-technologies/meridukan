<?php

namespace App\Services;

use Google\Cloud\Translate\V3\Client\TranslationServiceClient;
use Google\Cloud\Translate\V3\TranslateTextRequest;
use Throwable;

class GoogleTranslateService
{
    protected TranslationServiceClient $client;

    public function __construct()
    {
        putenv(
            'GOOGLE_APPLICATION_CREDENTIALS=' .
            storage_path('app/google/google-translate.json')
        );

        $this->client = new TranslationServiceClient();
    }

    public function translate($text, $targetLanguage, $sourceLanguage = null)
    {
        // Empty value ko Google API par mat bhejo
        $text = trim((string) $text);

        if ($text === '') {
            return '';
        }

        try {

            $projectId = env('GOOGLE_CLOUD_PROJECT_ID');

            $parent = $this->client->locationName($projectId, 'global');

            $request = (new TranslateTextRequest())
                ->setParent($parent)
                ->setContents([$text])
                ->setTargetLanguageCode($targetLanguage);

            // Source language sirf tab set karo jab pass ho
            if (!empty($sourceLanguage)) {
                $request->setSourceLanguageCode($sourceLanguage);
            }

            $response = $this->client->translateText($request);

            if (count($response->getTranslations()) > 0) {
                return $response->getTranslations()[0]->getTranslatedText();
            }

            return $text;

        } catch (Throwable $e) {

            \Log::error('Google Translate Error', [
                'text' => $text,
                'target' => $targetLanguage,
                'error' => $e->getMessage(),
            ]);

            // Translation fail ho to original text return kar do
            return $text;
        }
    }
}
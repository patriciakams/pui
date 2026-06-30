<?php

namespace App\Services;

class AIService
{
    public function analyzePublication(array $publicationData, array $bdoContext = []): array
    {
        throw new \RuntimeException("AI model not integrated yet");
    }

    public function compareWithOfficialDatabase(array $publication): array
    {
        throw new \RuntimeException("AI model not integrated yet");
    }

    public function classifyPublication(array $publication): array
    {
        throw new \RuntimeException("AI model not integrated yet");
    }
}

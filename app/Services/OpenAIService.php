<?php

namespace App\Services;

use LogicException;

/**
 * @deprecated Assessment recommendations are now database-driven through
 * RecommendationService. This class remains temporarily for migration history.
 */
class OpenAIService
{
    public function generateResponse(string $prompt): never
    {
        throw new LogicException(
            'OpenAI recommendations have been retired. Use RecommendationService.'
        );
    }
}

<?php

namespace App\Enums;

enum QuestionType: string
{
    case SingleChoice = 'single_choice';
    case MultipleChoice = 'multiple_choice';
    case ShortAnswer = 'short_answer';
    case ArtifactAnalysis = 'artifact_analysis';
    case FeatureDesign = 'feature_design';
    case ProductionIncident = 'production_incident';

    public function label(): string
    {
        return match ($this) {
            self::SingleChoice => 'Single choice',
            self::MultipleChoice => 'Multiple choice',
            self::ShortAnswer => 'Short answer',
            self::ArtifactAnalysis => 'Artifact analysis',
            self::FeatureDesign => 'Feature design',
            self::ProductionIncident => 'Production incident',
        };
    }

    public function isChoice(): bool
    {
        return match ($this) {
            self::SingleChoice, self::MultipleChoice => true,
            default => false,
        };
    }
}

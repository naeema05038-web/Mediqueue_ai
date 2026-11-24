<?php

class UrgencyScorer {
    
    public function score($symptoms) {
        $text = strtolower($symptoms);
        
        $urgency = 2;
        $service = "General Medicine";
        $reason = "General checkup";

        if (strpos($text, 'chest pain') !== false || strpos($text, 'bleeding') !== false || strpos($text, 'fainting') !== false || strpos($text, 'breath') !== false) {
            $urgency = 5;
            $service = "Emergency";
            $reason = "Detected critical red flag symptoms";
        } 
        elseif (strpos($text, 'fever') !== false || strpos($text, 'fracture') !== false || strpos($text, 'vomiting') !== false) {
            $urgency = 4;
            $service = "General Medicine";
            $reason = "Moderate to high severity symptoms";
        }
        elseif (strpos($text, 'child') !== false || strpos($text, 'baby') !== false) {
            $urgency = 3;
            $service = "Pediatrics";
            $reason = "Pediatric case";
        }
        elseif (strpos($text, 'cough') !== false || strpos($text, 'cold') !== false || strpos($text, 'headache') !== false) {
            $urgency = 1;
            $service = "General Medicine";
            $reason = "Minor symptoms";
        }

        return [
            'urgency' => $urgency,
            'service' => $service,
            'reason' => $reason
        ];
    }
}
?>
<?php
// ai/UrgencyScorer.php

class UrgencyScorer {
    
    public function score($symptoms) {
        $text = strtolower($symptoms);
        
        $urgency = 2;
        $service = "General Medicine";
        $reason = "General symptoms";

        // Urgency 5 (Emergency)
        // এখানে 'very bad' এবং 'not feeling well' যোগ করা হয়েছে
        if (strpos($text, 'chest pain') !== false || strpos($text, 'bleeding') !== false || strpos($text, 'fainting') !== false || strpos($text, 'breath') !== false || strpos($text, 'stroke') !== false || strpos($text, 'very bad') !== false || strpos($text, 'not feeling well') !== false) {
            $urgency = 5;
            $service = "Emergency";
            $reason = "Critical red flag or severe symptoms detected by AI";
        } 
        // Urgency 4 (High)
        elseif (strpos($text, 'high fever') !== false || strpos($text, 'fracture') !== false || strpos($text, 'deep cut') !== false) {
            $urgency = 4;
            $service = "General Medicine";
            $reason = "High severity detected by AI";
        }
        // Urgency 3 (Moderate)
        elseif (strpos($text, 'fever') !== false || strpos($text, 'dizziness') !== false || strpos($text, 'infection') !== false) {
            $urgency = 3;
            $service = "General Medicine";
            $reason = "Moderate severity detected by AI";
        }
        // Pediatrics
        elseif (strpos($text, 'child') !== false || strpos($text, 'baby') !== false) {
            $urgency = 3;
            $service = "Pediatrics";
            $reason = "Pediatric case detected";
        }
        // Urgency 1 (Low)
        elseif (strpos($text, 'cough') !== false || strpos($text, 'cold') !== false || strpos($text, 'rash') !== false) {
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
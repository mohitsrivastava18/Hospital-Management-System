<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['message'])) {
    echo json_encode(['error' => 'Message is empty']);
    exit;
}

$userMessage = strtolower($data['message']);

// Basic local mapping of symptoms to doctors
$symptomsMapping = [
    'heart' => 'Cardiologist',
    'chest pain' => 'Cardiologist',
    'skin' => 'Dermatologist',
    'rash' => 'Dermatologist',
    'acne' => 'Dermatologist',
    'brain' => 'Neurologist',
    'headache' => 'Neurologist',
    'migraine' => 'Neurologist',
    'stomach' => 'Gastroenterologist',
    'digestion' => 'Gastroenterologist',
    'bones' => 'Orthopedic',
    'joint pain' => 'Orthopedic',
    'fracture' => 'Orthopedic',
    'teeth' => 'Dentist',
    'tooth' => 'Dentist',
    'eye' => 'Ophthalmologist',
    'vision' => 'Ophthalmologist',
    'kidney' => 'Nephrologist',
    'children' => 'Pediatrician',
    'baby' => 'Pediatrician',
    'women' => 'Gynecologist',
    'pregnancy' => 'Gynecologist',
    'cancer' => 'Oncologist',
    'fever' => 'General Physician',
    'cold' => 'General Physician',
    'cough' => 'General Physician'
];

$recommendedDoctor = null;

foreach ($symptomsMapping as $symptom => $doctor) {
    if (strpos($userMessage, $symptom) !== false) {
        $recommendedDoctor = $doctor;
        break;
    }
}

if ($recommendedDoctor) {
    $aiResponse = "Based on your symptoms, I recommend visiting a **" . $recommendedDoctor . "**. Please book an appointment with our specialists.";
} else {
    $aiResponse = "I'm not entirely sure based on that. I recommend consulting our **General Physician** for a proper diagnosis.";
}

echo json_encode(['reply' => $aiResponse]);
?>

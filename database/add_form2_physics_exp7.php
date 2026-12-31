<?php
require_once __DIR__ . '/../includes/auth.php';
require_setup_access();
// C:\xampp\htdocs\togdheerLab\database\add_form2_physics_exp7.php
require_once __DIR__ . '/../includes/db_connect.php';

try {
    // Get subject_id for Physics
    $stmt = $pdo->prepare("SELECT id FROM subjects WHERE LOWER(name) = 'physics' LIMIT 1");
    $stmt->execute();
    $subject = $stmt->fetch();
    $subject_id = $subject ? $subject['id'] : 1;

    $experiments = [
        [
            'subject_id' => $subject_id,
            'slug' => 'surface-tension',
            'title' => 'Form 2 - Exp 7: Surface Tension',
            'objectives' => "Aim:\nTo demonstrate surface tension.",
            'theory' => "Surface tension is the property of the surface of a liquid that allows it to resist an external force. This occurs because cohesive forces between liquid molecules are stronger at the surface, creating a 'skin-like' effect. Even objects denser than water, like a metal pin, can float if they don't break this surface layer.",
            'materials' => "* Beaker\n* Water\n* Tissue paper\n* Greased steel pin",
            'procedure' => "1. Fill a beaker with water.\n2. Gently place a piece of tissue paper on the water surface.\n3. Carefully lay a greased pin flat on top of the tissue paper.\n4. Wait for the tissue paper to absorb water and sink to the bottom.\n5. Observe the pin.",
            'result' => "The tissue paper sinks, but the greased pin remains floating on the water surface.",
            'observation' => "* The water surface acts like a stretched elastic membrane under the pin.\n* A small depression is visible on the water surface where the pin lies.",
            'conclusion' => "Surface tension allows the pin to float despite being denser than water.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=surface_tension"
        ]
    ];

    $sql = "INSERT INTO experiments 
            (subject_id, slug, title, objectives, theory, materials, `procedure`, result, observation, conclusion, simulation_url)
            VALUES (:subject_id, :slug, :title, :objectives, :theory, :materials, :procedure, :result, :observation, :conclusion, :simulation_url)
            ON DUPLICATE KEY UPDATE 
            title=VALUES(title), objectives=VALUES(objectives), theory=VALUES(theory), 
            materials=VALUES(materials), `procedure`=VALUES(`procedure`), result=VALUES(result), 
            observation=VALUES(observation), conclusion=VALUES(conclusion), simulation_url=VALUES(simulation_url)";
            
    $stmt = $pdo->prepare($sql);
    
    $count = 0;
    foreach ($experiments as $exp) {
        $stmt->execute($exp);
        $count++;
    }
    
    echo "Successfully added $count Form 2 Physics experiment (Surface Tension).\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

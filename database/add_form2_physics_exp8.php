<?php
require_once __DIR__ . '/../includes/auth.php';
require_setup_access();
// C:\xampp\htdocs\togdheerLab\database\add_form2_physics_exp8.php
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
            'slug' => 'expansion-of-solids',
            'title' => 'Form 2 - Exp 8: Expansion of Solids',
            'objectives' => "Aim:\nTo demonstrate thermal expansion of solids.",
            'theory' => "Thermal expansion is the tendency of matter to change in shape, area, and volume in response to a change in temperature. When a solid is heated, its atoms vibrate faster about their fixed points and move slightly further apart. This causes the entire solid object to expand in all directions.",
            'materials' => "* Ball and ring apparatus (Gravesande's apparatus)\n* Bunsen burner (Heat source)\n* Tongs",
            'procedure' => "1. Ensure the metal ball passes freely through the metal ring at room temperature.\n2. Heat the metal ball strongly using the Bunsen burner for a few minutes.\n3. Attempt to pass the hot metal ball through the ring again.\n4. Allow the ball to cool down (or dip it in cold water) and test if it passes through the ring again.",
            'result' => "The cold ball passes through the ring. The hot ball gets stuck and cannot pass through the ring.",
            'observation' => "* Before heating, the ball easily drops through the ring.\n* After heating, the ball's diameter increases and it rests on top of the ring, unable to pass.\n* After cooling, it passes through again.",
            'conclusion' => "Solids expand when heated and contract when cooled.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=expansion_solids"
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
    
    echo "Successfully added $count Form 2 Physics experiment (Expansion of Solids).\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

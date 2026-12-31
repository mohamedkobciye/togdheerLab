<?php
require_once __DIR__ . '/../includes/auth.php';
require_setup_access();
// C:\xampp\htdocs\togdheerLab\database\add_form2_physics_exp5_6.php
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
            'slug' => 'cohesion-and-adhesion',
            'title' => 'Form 2 - Exp 5: Cohesion and Adhesion',
            'objectives' => "Aim:\nTo demonstrate cohesive and adhesive forces.",
            'theory' => "Cohesion is the force of attraction between molecules of the same substance, while adhesion is the force of attraction between molecules of different substances. The shape of a liquid drop on a surface depends on the relative strengths of cohesive forces within the liquid and adhesive forces between the liquid and the surface.",
            'materials' => "* Glass plate\n* Waxed surface\n* Water\n* Dropper",
            'procedure' => "1. Place drops of water on both the clean glass plate and the waxed surface using a dropper.\n2. Observe and compare the shapes of the water drops on both surfaces.",
            'result' => "Water spreads on glass due to strong adhesion but forms rounded drops on wax due to strong cohesion.",
            'observation' => "* Water drops spread out and wet the clean glass surface.\n* Water forms nearly spherical, rounded drops on the waxed surface.",
            'conclusion' => "Water spreads on glass due to adhesion but forms rounded drops on wax due to cohesion.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=cohesion_adhesion"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'capillary-action',
            'title' => 'Form 2 - Exp 6: Capillary Action',
            'objectives' => "Aim:\nTo demonstrate capillary action.",
            'theory' => "Capillary action is the ability of a liquid to flow in narrow spaces without the assistance of, or even in opposition to, external forces like gravity. This occurs because of intermolecular forces between the liquid and surrounding solid surfaces. If adhesion is stronger than cohesion (like water and glass), the liquid rises. If cohesion is stronger (like mercury and glass), the liquid is depressed.",
            'materials' => "* Capillary tubes (various diameters)\n* Beakers\n* Water\n* Mercury",
            'procedure' => "1. Fill one beaker with water and another with mercury.\n2. Dip a clean capillary tube vertically into the water.\n3. Dip another clean capillary tube vertically into the mercury.\n4. Observe the liquid levels inside the capillary tubes relative to the liquid levels in the beakers.",
            'result' => "Water rises in the glass capillary tube (capillary rise) while mercury falls (capillary depression).",
            'observation' => "* The water level inside the capillary tube is higher than the water level in the beaker.\n* The mercury level inside the capillary tube is lower than the mercury level in the beaker.",
            'conclusion' => "Water rises while mercury falls because of differences between adhesive and cohesive forces.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=capillary_action"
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
    
    echo "Successfully added $count Form 2 Physics experiments.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

<?php
require_once __DIR__ . '/../includes/auth.php';
require_setup_access();
// C:\xampp\htdocs\togdheerLab\database\add_chemistry_exp10.php
require_once __DIR__ . '/../includes/db_connect.php';

try {
    // Get subject_id for Chemistry
    $stmt = $pdo->prepare("SELECT id FROM subjects WHERE LOWER(name) = 'chemistry' LIMIT 1");
    $stmt->execute();
    $subject = $stmt->fetch();
    $subject_id = $subject ? $subject['id'] : 2;

    $experiments = [
        [
            'subject_id' => $subject_id,
            'slug' => 'reactivity-of-metals-experiment',
            'title' => '10: Reactivity of Metals (displacement reaction)',
            'objectives' => "Aim:\nTo compare metal reactivity.",
            'theory' => "Metals differ in their reactivity when reacting with acids. More reactive metals will displace hydrogen from the acid more readily and vigorously, releasing hydrogen gas bubbles.",
            'materials' => "* Test tubes\n* Metal strips (Magnesium, Zinc, Copper)\n* Acid solution",
            'procedure' => "1. Place the metal strips (Magnesium, Zinc, Copper) into separate test tubes.\n2. Add the acid solution to each test tube.\n3. Observe the rate of bubble formation.",
            'result' => "Magnesium produces the most bubbles, zinc produces fewer bubbles, and copper produces no bubbles.",
            'observation' => "* More reactive metals produce more bubbles.",
            'conclusion' => "The reactivity series of the tested metals is Magnesium > Zinc > Copper.",
            'simulation_url' => "/togdheerLab/chemistry/index.php?topic=reactivity_of_metals"
        ]
    ];

    $insertStmt = $pdo->prepare("
        INSERT INTO experiments (subject_id, slug, title, objectives, theory, materials, `procedure`, result, observation, conclusion, simulation_url)
        VALUES (:subject_id, :slug, :title, :objectives, :theory, :materials, :procedure, :result, :observation, :conclusion, :simulation_url)
        ON DUPLICATE KEY UPDATE 
            title = VALUES(title),
            objectives = VALUES(objectives),
            theory = VALUES(theory),
            materials = VALUES(materials),
            `procedure` = VALUES(`procedure`),
            result = VALUES(result),
            observation = VALUES(observation),
            conclusion = VALUES(conclusion),
            simulation_url = VALUES(simulation_url)
    ");

    $count = 0;
    foreach ($experiments as $exp) {
        $insertStmt->execute($exp);
        $count++;
    }

    echo "Successfully inserted/updated $count experiment(s) for Chemistry.\n";

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}

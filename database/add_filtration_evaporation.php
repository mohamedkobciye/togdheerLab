<?php
require_once __DIR__ . '/../includes/auth.php';
require_setup_access();
// C:\xampp\htdocs\togdheerLab\database\add_filtration_evaporation.php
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
            'slug' => 'filtration-experiment',
            'title' => '1: Filtration Experiment',
            'objectives' => "Aim:\nTo separate an insoluble solid from a liquid.\nExample: Separating sand from water.",
            'theory' => "Filtration is a separation technique used to separate an insoluble solid from a liquid. When a mixture of an insoluble solid and a liquid is passed through a porous filter paper in a funnel, the liquid passes through the pores and is collected as the filtrate, while the solid particles are too large to pass through and remain on the filter paper as residue.",
            'materials' => "* Filter funnel\n* Filter paper\n* Beaker\n* Glass rod\n* Conical flask",
            'procedure' => "1. Fold the filter paper and place it in the funnel.\n2. Pour the sand-water mixture through the funnel.\n3. Collect the liquid that passes through (filtrate).",
            'result' => "Clear water collects in the conical flask while sand remains on the filter paper.",
            'observation' => "* Sand remains on the filter paper (residue).\n* Clear water collects in the flask (filtrate).",
            'conclusion' => "Filtration separates insoluble solids from liquids",
            'simulation_url' => "/togdheerLab/chemistry/index.php?topic=filtration"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'evaporation-experiment',
            'title' => '2: Evaporation Experiment',
            'objectives' => "Aim:\nTo obtain a soluble solid from a solution.\nExample: Obtaining salt from salt solution.",
            'theory' => "Evaporation is a separation method used to recover a soluble solid solute dissolved in a solvent liquid. By applying heat energy, the liquid solvent gains kinetic energy and changes phase into vapour, leaving the solid dissolved crystals behind in the evaporating dish.",
            'materials' => "* Evaporating dish\n* Tripod stand\n* Wire gauze\n* Bunsen burner\n* Beaker",
            'procedure' => "1. Pour salt solution into an evaporating dish.\n2. Heat gently until water evaporates.\n3. Collect the remaining salt crystals.",
            'result' => "All liquid water vaporizes into the atmosphere, leaving dry white salt crystals in the evaporating dish.",
            'observation' => "* Water changes into vapour.\n* Salt crystals remain.",
            'conclusion' => "Evaporation separates dissolved solids from liquids",
            'simulation_url' => "/togdheerLab/chemistry/index.php?topic=evaporation"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'crystallization-experiment',
            'title' => '3: Crystallization Experiment',
            'objectives' => "Aim:\nTo obtain pure crystals from a solution.",
            'theory' => "Crystallization is a separation and purification process used to obtain pure solid crystals from a solution. Heating concentrates the solution to saturation; upon cooling, the solubility decreases rapidly, causing pure solid crystals to precipitate out in structured crystal lattices.",
            'materials' => "* Beaker\n* Evaporating dish\n* Bunsen burner\n* Filter paper\n* Funnel",
            'procedure' => "1. Heat the solution to concentrate it.\n2. Allow it to cool.\n3. Crystals form.\n4. Filter and dry the crystals.",
            'result' => "Pure solid crystals precipitate out upon cooling and are isolated via filtration.",
            'observation' => "Solid crystals appear.",
            'conclusion' => "Crystallization produces pure crystals.",
            'simulation_url' => "/togdheerLab/chemistry/index.php?topic=crystallization"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'simple-distillation-experiment',
            'title' => '4: Simple Distillation Experiment',
            'objectives' => "Aim:\nTo separate a solvent from a solution.\nExample: Obtaining pure water from salt water.",
            'theory' => "Simple distillation is a physical separation process used to separate a liquid solvent from a non-volatile dissolved solute based on differences in boiling point. Heating vaporizes the volatile solvent, which travels through a Liebig condenser where cold water cools it back into a pure liquid distillate collected in a receiver flask.",
            'materials' => "* Distillation flask\n* Thermometer\n* Condenser\n* Receiver\n* Heat source",
            'procedure' => "1. Heat the solution in the flask.\n2. Water evaporates.\n3. Vapour condenses in the condenser.\n4. Collect pure water.",
            'result' => "Pure solvent water is vaporized, condensed, and collected as pure liquid in the receiver flask, leaving non-volatile solutes behind.",
            'observation' => "A colourless liquid is collected.",
            'conclusion' => "Distillation separates liquids based on different boiling point",
            'simulation_url' => "/togdheerLab/chemistry/index.php?topic=distillation"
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
    foreach ($experiments as $exp) {
        $stmt->execute($exp);
        echo "Successfully synced: " . $exp['title'] . "\n";
    }
    echo "Database sync completed successfully!\n";

} catch (Exception $e) {
    echo "Error syncing database: " . $e->getMessage() . "\n";
}

<?php
require_once __DIR__ . '/../includes/auth.php';
require_setup_access();
// C:\xampp\htdocs\togdheerLab\database\add_form2_physics_experiments.php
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
            'slug' => 'brownian-motion-experiment',
            'title' => 'Form 2 - Exp 1: Brownian Motion',
            'objectives' => "Aim:\nTo demonstrate Brownian motion in air.",
            'theory' => "Brownian motion is the continuous, random, haphazard motion of microscopic suspended particles in a fluid (liquid or gas). When smoke particles inside a smoke cell are illuminated under a microscope, bright specks of smoke are observed constantly changing direction. This occurs because tiny invisible air molecules moving at high velocities bombard the larger smoke particles unevenly from all sides.",
            'materials' => "* Smoke cell glass container\n* Compound microscope\n* Intense bright light source / converging lens\n* Drinking straw & smouldering paper (smoke source)\n* Glass cover slip",
            'procedure' => "1. Fill the smoke cell with a small amount of smoke using a drinking straw.\n2. Seal the cell with a glass cover slip.\n3. Illuminate the smoke cell from the side using a bright concentrated light source.\n4. Focus the microscope onto the illuminated smoke cell.\n5. Observe the motion of the illuminated smoke specks.",
            'result' => "Bright specks of smoke execute continuous random zigzag motion against a dark background.",
            'observation' => "* Smoke specks move in unpredictable zigzag trajectories without stopping.\n* Higher temperature increases the speed of random motion.",
            'conclusion' => "Smoke particles move randomly because they are continuously hit by air molecules.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=brownian_motion"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'electromagnetism-experiment',
            'title' => 'Form 2 - Exp 2: Electromagnetism',
            'objectives' => "Aim:\nTo construct and test an electromagnet.",
            'theory' => "Electromagnetism is the magnetic field produced by an electric current. When an electric current flows through a coil of insulated wire wound around a soft iron core, a temporary magnetic field is created. The magnetic field strength (B) increases with increasing current (voltage) and increasing number of coil turns (N). When current is switched off, magnetism disappears.",
            'materials' => "* Soft iron nail (core)\n* Insulated copper wire\n* DC Battery / Power supply\n* Knife switch\n* Box of iron paper clips",
            'procedure' => "1. Wind insulated copper wire tightly around a soft iron nail to form a solenoid coil.\n2. Connect the wire ends to a battery through a switch.\n3. Close the switch to pass electric current through the coil.\n4. Bring the nail tip near a pile of paper clips and count how many clips are picked up.\n5. Increase the number of turns (N) and voltage (V) to observe magnetic force changes.\n6. Open the switch to show that paper clips fall off when current stops.",
            'result' => "The iron nail becomes magnetized when current flows and attracts paper clips. Increasing coil turns or current increases magnetic strength.",
            'observation' => "* Paper clips are attracted to the iron nail tip when current is switched ON.\n* Paper clips drop immediately when switch is opened (OFF).",
            'conclusion' => "Electric current flowing through a coil produces a magnetic field.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=electromagnetism"
        ],
        [
            'subject_id' => $subject_id,
            'slug' => 'diffusion-in-liquids-experiment',
            'title' => 'Form 2 - Exp 3: Diffusion in Liquids',
            'objectives' => "Aim:\nTo investigate diffusion in liquids.",
            'theory' => "Diffusion is the net movement of particles from a region of higher concentration to a region of lower concentration down a concentration gradient due to random thermal motion. In liquids, solute particles intermingle with solvent water molecules until a uniform concentration distribution is achieved throughout the liquid.",
            'materials' => "* Glass beaker\n* Thistle funnel / long pipette\n* Distilled water\n* Concentrated Copper(II) sulphate solution (blue)\n* Stopwatch",
            'procedure' => "1. Fill a glass beaker with distilled water.\n2. Using a long funnel, carefully pour concentrated Copper(II) sulphate solution beneath the water at the bottom of the beaker.\n3. Observe the sharp boundary initially formed between the dense blue solution and clear water.\n4. Leave the beaker undisturbed and observe the movement of blue particles over time.\n5. Note how the blue color gradually spreads upward throughout the beaker until uniform.",
            'result' => "The intense blue color spreads slowly upward from the bottom, turning the entire liquid uniformly light blue.",
            'observation' => "* A distinct boundary separates clear water and blue solution at t = 0.\n* Blue copper sulphate particles move upward against gravity due to diffusion.\n* Increasing temperature accelerates diffusion rate.",
            'conclusion' => "Particles move from regions of high concentration to low concentration until evenly mixed.",
            'simulation_url' => "/togdheerLab/physics/index.php?topic=diffusion_liquids"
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
    echo "Form 2 Physics Database sync completed successfully!\n";

} catch (Exception $e) {
    echo "Error syncing database: " . $e->getMessage() . "\n";
}

<?php
session_start();

// Initialize student data
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

// Add student
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $age = intval($_POST['age']);
    $score = intval($_POST['score']);
    if ($name && in_array($gender, ['Male', 'Female']) && $age > 0) {
        $_SESSION['students'][] = [
            'name' => ucfirst($name),
            'gender' => $gender,
            'age' => $age,
            'score' => $score,
            'present' => false,
        ];
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Mark Present / Absent
if (isset($_POST['mark'])) {
    $index = $_POST['index'];
    if (isset($_SESSION['students'][$index])) {
        $_SESSION['students'][$index]['present'] = !$$_SESSION['students'][$index]['present'];
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Delete student
if (isset($_POST['delete'])) {
    $index = $_POST['index'];
    unset($_SESSION['students'][$index]);
    $_SESSION['students'] = array_values($_SESSION['students']);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Reset all
if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Search
$searchQuery = '';
$filteredStudents = $_SESSION['students'];
if (isset($_POST['search'])) {
    $searchQuery = strtolower(trim($_POST['search_name']));
    $filteredStudents = array_filter($_SESSION['students'], function ($student) use ($searchQuery) {
        return strpos(strtolower($student['name']), $searchQuery) !== false;
    });
}

// Position Calculation
$positionedStudents = $_SESSION['students'];
usort($positionedStudents, function ($a, $b) {
    return $b['score'] <=> $a['score'];
});
foreach ($positionedStudents as $i => $student) {
    $positionedStudents[$i]['position'] = $i + 1;
}

// Absentee count
$absentees = count(array_filter($_SESSION['students'], fn($s) => !$s['present']));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Attendance Sheet</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: #98a09cff;
            padding: 15px;
            color: white;
            text-align: center;
            font-size: 1.5em;
        }

        .container {
            max-width: 960px;
            margin: auto;
            background: #fff;
            padding: 30px;
        }

        h2 {
            color:  black;
            border-bottom: 2px solid #98a09cff;
            padding-bottom: 5px;
        }

        form input, select {
            padding: 10px;
            margin: 5px 0;
            width: 100%;
            font-size: 1em;
        }

        form button {
            padding: 10px 20px;
            background: #98a09cff;
            color: white;
            border: none;
            margin-top: 10px;
            cursor: pointer;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .column {
            flex: 1;
        }

        .student {
            background: #f4f4f4;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
        }

        .present { color: green; font-weight: bold; }
        .absent { color: red; font-weight: bold; }

        .actions form {
            display: inline;
        }

        .info {
            font-size: 0.95em;
        }

        .footer {
            margin-top: 30px;
            font-size: 1.1em;
            text-align: center;
            color: #444;
        }
    </style>
</head>
<body>
    <div class="navbar">📚 School Attendance Sheet</div>
    <div class="container">
        <h2>Add Student</h2>
        <form method="post">
            <input type="text" name="name" placeholder="Student Name" required>
            <select name="gender" required>
                <option value="">-- Select Gender --</option>
                <option>Male</option>
                <option>Female</option>
            </select>
            <input type="number" name="age" placeholder="Age" required>
            <input type="number" name="score" placeholder="Score (0-100)" required>
            <button type="submit" name="add">Add Student</button>
        </form>

        <h2>Search Student</h2>
        <form method="post">
            <input type="text" name="search_name" placeholder="Enter name to search" value="<?= htmlspecialchars($searchQuery) ?>">
            <button type="submit" name="search">Search</button>
        </form>

        <h2>Student List</h2>
        <div class="row">
            <div class="column">
                <h3>👦 Male Students</h3>
                <?php foreach ($filteredStudents as $index => $student): ?>
                    <?php if ($student['gender'] === 'Male'): ?>
                        <div class="student">
                            <strong><?= $student['name'] ?></strong> 
                            (<?= $student['age'] ?> yrs) - 
                            <span class="<?= $student['present'] ? 'present' : 'absent' ?>">
                                <?= $student['present'] ? 'Present' : 'Absent' ?>
                            </span>
                            <div class="info">Score: <?= $student['score'] ?></div>
                            <div class="actions">
                                <form method="post">
                                    <input type="hidden" name="index" value="<?= $index ?>">
                                    <button name="mark">Mark</button>
                                    <button name="delete">Delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="column">
                <h3>👧 Female Students</h3>
                <?php foreach ($filteredStudents as $index => $student): ?>
                    <?php if ($student['gender'] === 'Female'): ?>
                        <div class="student">
                            <strong><?= $student['name'] ?></strong> 
                            (<?= $student['age'] ?> yrs) - 
                            <span class="<?= $student['present'] ? 'present' : 'absent' ?>">
                                <?= $student['present'] ? 'Present' : 'Absent' ?>
                            </span>
                            <div class="info">Score: <?= $student['score'] ?></div>
                            <div class="actions">
                                <form method="post">
                                    <input type="hidden" name="index" value="<?= $index ?>">
                                    <button name="mark">Mark</button>
                                    <button name="delete">Delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <h2>🏆 Scores & Position</h2>
        <?php foreach ($positionedStudents as $student): ?>
            <div class="student">
                <strong><?= $student['name'] ?></strong> — 
                Score: <?= $student['score'] ?> | 
                Position: <?= $student['position'] ?>
            </div>
        <?php endforeach; ?>

        <div class="footer">
            📋 Total Absentees: <?= $absentees ?>
        </div>

        <form method="post">
            <button name="reset" style="background: crimson;">Reset All</button>
        </form>
    </div>
</body>
</html>

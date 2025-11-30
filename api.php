<?php
 header('Content-Type: application/json');
 require_once 'db.php';

 $action = $_GET['action'] ?? null;
 if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $payload = json_decode(file_get_contents('php://input'),true);
    $action = $payload['action'] ?? $action;
 }

 switch($action){
    case 'getSubjects':
        echo json_encode(['subjects'=>['Mathematics', 'English', 'Physics', 'Chemistry', 'Biology', 'Economics', 'Accounting', 'Government', 'Geography']]);
        break;

        case 'getTopics':
            $subject = $_GET['subject'] ?? 'General';
            $topics = ['Mathematics'=>['Algebra', 'Geometry', 'Calculus'],
            'English'=>['Comprehension', 'Grammar', 'Essay'],
            'Physics'=>['Mechanics', 'Waves', 'Electricity']
        ];

        echo json_encode(['topics'=>$topics[$subject] ?? ['Intro', 'Examples', 'Summary']]);
        break;

        case 'getLesson':
            $subject = $_GET['subject']?? 'General';
            $topic = $_GET['topic'] ?? 'Intro';

            $lesson = "<h3>{$subject} - {$topic}</h3><p>This is a sample lesson. Add content from the CMS.</p>";
            echo json_encode(['lesson'=>$lesson]);
            break;

            case'getDailyQuest':
                echo json_encode(['title'=>'Daily Practice', 'desc'=>'Answer 10 MCQs in Algebra', 'coins'=>10]);
                break;

                case 'syncProgress':
                    $payload = json_decode(file_get_contents('phph://input'), true);
                    echo json_encode(['ok'=>true]);
                    break;

                    default:
                    echo json_encode(['status'=>'ok','message'=>'Renaissance API']);
                    break;
                
 }
?>
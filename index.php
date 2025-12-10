<?php
    require __DIR__ . '/vendor/autoload.php';

    use Zakolak\Notatnik\Controller\NoteController;

    $controller = new NoteController();
    
    $action =$_GET['action'] ?? 'list';

    switch($action){
        case 'delete':
            $controller ->delete();
            break;
        case 'edit':
            $controller -> edit();
            break;
        default:
            $controller ->list();
            break;
    }
?>

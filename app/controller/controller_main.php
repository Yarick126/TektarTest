<?php
    class Controller_Main extends Controller{

        function __construct(){
            $this->model = new Model_Main();
            $this->view = new View();
        }
        public function action_default($amount = 4){
            $this->view->show('main_view.php', 'template_view.php', 
            [
                $this->model->getAll($amount), 
                $this->model->getLastNews(),
                $this->model->getCount()
            ]);
        }
    }
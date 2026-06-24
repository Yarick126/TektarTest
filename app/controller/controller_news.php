<?php
    class Controller_News extends Controller{
        function __construct(){
            $this->model = new Model_News();
            $this->view = new View();
        }
        public function action_default($id = null){
            $this->view->show('news_view.php', 'template_view.php', $this->model->getByid($id));
        }
    }
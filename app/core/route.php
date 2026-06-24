<?php
class Route {
    public static function start() {

        $controller_name = 'Main';
        $action_name = 'default';
        $params = 4;
        $routes = explode('/', $_SERVER['REQUEST_URI']);
        function mb_ucfirst($str) {
            $fc = mb_strtoupper(mb_substr($str, 0, 1));
            return $fc . mb_substr($str, 1);
        }
        if(!empty($routes[2])){
            $page_param = explode('?', $routes[2]);
            if($page_param[0] != 'index.php'){
                $controller_name = mb_ucfirst(explode('.', $page_param[0])[0]);
            }
        }
        if(isset($_GET['amount'])){
            $params = $_GET['amount'];
        }
        if(isset($_GET['id'])){
            $params = $_GET['id'];
        }

        $model_name = 'Model_' . $controller_name;
        $controller_name = 'Controller_' . $controller_name;
        $action_name = 'action_'. $action_name;

        $model_file = strtolower($model_name) . '.php';
        $model_path = 'app/model/'. $model_file;
        if(file_exists($model_path)){
            include $model_path;
        }

        $controller_file = strtolower($controller_name) . '.php';
        $controller_path = 'app/controller/'. $controller_file;
        if(file_exists($controller_path)){
            include $controller_path;
        }

        $controller = new $controller_name;
        $action = $action_name;
        
        if(method_exists($controller, $action)){
            $controller->action_default($params);
        }
        else {
            throw new Exception('Not found ');
        }
    }
    static function ErrorPage404()
	{
        $host = 'http://'.$_SERVER['HTTP_HOST'].'/';
        header('HTTP/1.1 404 Not Found');
		header("Status: 404 Not Found");
		header('Location:'.$host.'404');
    }
}
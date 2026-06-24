<?php
    class Model_Main extends Model {
 
        public function getAll($amount = 4){
            $conn = new DataBase();
            $offset = $amount-4;
            $result = $conn->query("SELECT * FROM news ORDER BY date DESC LIMIT 4 OFFSET " . $offset);
            $array = [];
            $news_array = [];
            if($result){
                $array = $result->fetch_all();
                foreach($array as $key => $item){
                    $date = explode(' ',$item[1]);
                    $date = implode('.',array_reverse(explode('-', $date[0])));
                    $news_array[$key]['ID'] = $item[0];
                    $news_array[$key]['DATE'] = $date;
                    $news_array[$key]['TITLE'] = $item[2];
                    $news_array[$key]['SHORT_DESC'] = $item[3];
                    $news_array[$key]['LONG_DESC'] = $item[4];
                    $news_array[$key]['IMAGE'] = $item[5];
                }

            }
            $conn->dissconnect();
            return $news_array;
        }
        public function getCount(){
            $conn = new DataBase();
            $count = $conn->query('SELECT COUNT(*) FROM news')->fetch_assoc();
            $conn->dissconnect();
            return $count;
        }
        public function getLastNews(){
            $conn = new DataBase();
            $result = $conn->query("SELECT title, announce, image FROM news ORDER BY date DESC LIMIT 1");
            $array = [];
            if($result){
                $array = $result->fetch_assoc();
            }
            $conn->dissconnect();
            return $array;
        }
    }
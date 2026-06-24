<?php 
    class Model_News extends Model {
        function getByid($id){
            $conn = new DataBase();
            $result = $conn->query('SELECT * FROM news WHERE id=' . $id );
            $news_item = [];

            if($result){
                $news_item = $result->fetch_assoc();                     
                $news_item['date'] = explode(' ',$news_item['date']);
                $news_item['date'] = implode('.',array_reverse(explode('-', $news_item['date'][0])));
            }
            else
                $news_item = 'NOT FOUND';
            $conn->dissconnect();
            return $news_item;
        }
    }
<?php
    class View{
        public function show($content_view, $template_view, $data = null){
            include 'app/view/' .$template_view;
        }
    }
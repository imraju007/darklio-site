<?php
class Controller{
    private function loadView($file, $args = Null){

        // ensure the file exists
        if ( !file_exists( $file ) ) {
            return '';
        }

        // Make values in the associative array easier to access by extracting them
        if ( is_array( $args ) ){
            extract( $args );
        }
        // buffer the output (including the file is "output")
        ob_start();
        include $file;
        return ob_get_clean();
    }


    public function display_header($data){
        echo $this->loadView("views/header.view.php", $data);
    }

    public function render_view($page_path,$data) {
        echo $this->loadView(
            $page_path,
            $data
        );
    }

    public function process_template($page_path, $data){
        $element = $this->loadView( $page_path );

        $template = "";
        if(isset($data['replacer'])){
            foreach ($data['replacer'] as $key => $value) {
                $template = str_replace('{{' . $key . '}}', $value, $element);
            }
        }else{
            $template = $element;
        }

        return $template;
    }

}


?>
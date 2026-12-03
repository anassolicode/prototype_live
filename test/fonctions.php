

<?php 
/**
 * Summary of get_dernier_project
 * @return array
 */
function get_dernier_project(){
    $ficher = __DIR__ . '/data/project.json';
    if(!file_exists($ficher)){
        return [] ;

    }

    $content_json = file_get_contents($ficher);
    $project = json_decode($content_json, true);
    return is_array($project)? $project : [] ;

}
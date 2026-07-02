<?php
    $clients = [
        0=>['nomPrenom'=>'Rougui Sy','tel'=>'773438165','address'=>'HLM5'],
        1=>['nomPrenom'=>'mami sow','tel'=>'77007788','address'=>'Dakar'],
    ];

    function saveClient(array &$clients, array $newClient){
        $clients []=$newClient;
    }
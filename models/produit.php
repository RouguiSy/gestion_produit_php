<?php 
    
    $products = [
        0=>['ref'=>'REF001','libelle'=>'lib1','prix'=>4000,'quantite'=>18],
        1=>['ref'=>'REF002','libelle'=>'lib2','prix'=>200,'quantite'=>8]
    ];

    function saveProduct(array &$products, array $product){
        $products[] = $product;
    }

    function getProductByLibelle (array $products, string $value): int{
        foreach ($products as $index => $product) {
                    if ($product["libelle"] == $value){
                    return $index;
                }
            }
            return -1 ;
    }

    function supprimerProduit (int $index, array &$products): array {
        return array_splice($products, $index, 1)[0];            
    } 

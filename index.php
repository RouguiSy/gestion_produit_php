<?php

    include __DIR__ . '/models/produit.php';
    include __DIR__ . '/utils/validator.php';
    include __DIR__ . '/utils/errors.php';
    include __DIR__ . '/services/produitService.php';
    include __DIR__ . '/controllers/produit.model.php';


    createProduct();
    archiverProduit ();
    creerProduct();

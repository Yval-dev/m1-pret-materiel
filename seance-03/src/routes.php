<?php
return [
    ['GET',  '#^/$#',                     'action_accueil'],
    ['GET',  '#^/equipements$#',          'action_liste'],
    ['GET',  '#^/equipements/([1-9]+)$#', 'action_detail'],
    ['GET',  '#^/prets/nouveau$#',        'action_formulaire'],
    ['POST', '#^/prets/nouveau$#',        'action_formulaire'],
];

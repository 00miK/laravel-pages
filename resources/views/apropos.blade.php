@extends('layouts.app')

@section('title', 'À propos - Laravel Pages')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1 class="display-4 text-primary">À propos de ce projet</h1>
        <p class="lead mt-4">
            Laravel Pages est un projet pédagogique développé pour apprendre les bases de Laravel. 
            Il couvre les concepts fondamentaux tels que le routing, les contrôleurs, les vues Blade, 
            et l'intégration de Bootstrap pour le style.
        </p>
        <p>
            Ce projet a été réalisé en utilisant Laravel 10 (ou la version installée), PHP, 
            et les bonnes pratiques de développement web moderne. L'objectif est de comprendre 
            comment structurer une application Laravel simple mais complète.
        </p>
        <p>
            Le code source est disponible sur GitHub avec un historique de commits propre 
            et des branches pour chaque fonctionnalité développée.
        </p>
    </div>
</div>
@endsection
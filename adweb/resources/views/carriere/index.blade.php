@extends('master')
@section('content')
   <div class="container py-60">
    <div class="row">
        <div class="col-md-12">
            <h2 class="text-center">Offres d'emploi</h2>
        </div>
    </div>
    <div class="row">
        @foreach($offer as $item)
            <div class="col-md-6 col-sm-12">
                <div class="card mb-3">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <div class="card-body">
                                <h5 class="card-title">{{$item->title}}</h5>
                                <p class="fs-12 pt-180 text-left">{{$item->excerpt}}</p>
                                <a href="#" class="card-link theme-color link-underline-light text-left">Postuler <i class="fa-solid fa-arrow-right mr-2"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <img src="{{ asset ( '/storage/'. $item->image) }}" style="aspect-ratio: 1 / 1;" alt="" srcset="">
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="row">
        <div class="col-md-12">
            <a href="#" class="btn btn-primary">Voir toutes les offres</a>
        </div>
    </div>
   </div>
@endsection

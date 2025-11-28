@extends('front_end.template.layout')
@section('header')
   
@stop

@section('content')
<section class="dark-bg">
    <div class="container">
        <div class="row justify-content-center mt-4 mt-lg-5">
            <div class="col-lg-8 text-center">
                <h1 class="text-white mb-0">{{ $page_heading }}</h1>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <p> {!! $page->desc_en !!}</p>
            </div>
        </div>
    </div>
</section>
 
@stop

@section('script')
@stop
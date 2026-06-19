@extends('base.base')
@section('content')
    <div class="form-content  shadow w-50 p-5 text-center" style="border-radius: 10px;">
        <form action="" method="POST">
            <h3>CONFIRMATION DE DEMANDE</h3>
            @csrf
            @method('PUT')
            <div class="form-group mt-3">
                <input type="text" v>
            </div>
        </form>
    </div>
@endsection
@extends('layouts.app')
@section('title','Реєстрація')
@section('content')
@include('auth.form',['register'=>true])
@endsection

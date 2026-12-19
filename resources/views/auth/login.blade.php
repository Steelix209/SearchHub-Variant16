@extends('layouts.app')
@section('title','Вхід')
@section('content')
@include('auth.form',['register'=>false])
@endsection

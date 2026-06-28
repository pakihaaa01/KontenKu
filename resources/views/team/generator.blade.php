@extends('layouts.dashboard')

@section('title', 'AI Generator - SocialManager')
@section('page-title', 'AI Content Generator')
@section('page-description', 'Buat konten kreatif dengan bantuan AI')

@section('content')
    @livewire('content-generator')
@endsection

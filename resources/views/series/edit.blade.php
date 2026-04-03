<x-layout title="Editar Série">
    <x-series.form :action="route('series.update', $series['id'])" :update="true" :nome="$series['series_name']" :seasons="$seasons->count()" :episodes="$episodes->count()"/>
</x-layout>
@php use App\Livewire\CompartmentInterpolationsEditor; @endphp
<div>
    @livewire(CompartmentInterpolationsEditor::class, ['compartmentId' => $compartment->id], key('comp-interp-editor-' . $compartment->id))
</div>

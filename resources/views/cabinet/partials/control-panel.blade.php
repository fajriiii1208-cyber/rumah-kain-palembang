{{-- Panel kontrol kuningan: kenop pemutar drum & tuas penambah gulungan --}}
<div class="h-full" x-data="cabinetControls">
<div class="cabinet-control-panel surface-brushed-brass">
    <span class="panel-rivet panel-rivet--tl" aria-hidden="true"></span>
    <span class="panel-rivet panel-rivet--tr" aria-hidden="true"></span>
    <span class="panel-rivet panel-rivet--bl" aria-hidden="true"></span>
    <span class="panel-rivet panel-rivet--br" aria-hidden="true"></span>

    <p class="cabinet-panel-title">Panel Kontrol · Drum Wastra</p>

    <div class="cabinet-panel-row">
        {{-- Kenop pemilih --}}
        <div class="cabinet-knob-group">
            <button
                type="button"
                class="cabinet-knob"
                @click="onKnobClick()"
                @wheel.prevent="onKnobWheel($event)"
                aria-label="Putar kenop untuk memilih gulungan kain berikutnya"
                title="Putar pilih kain"
            >
                <span class="cabinet-knob-edge" aria-hidden="true"></span>
                <span class="cabinet-knob-pointer" aria-hidden="true"></span>
                <span class="cabinet-knob-center" aria-hidden="true"></span>
            </button>
            <div class="cabinet-knob-mini-row">
                <button type="button" class="cabinet-mini-btn" @click="rotate(-1)" aria-label="Gulungan sebelumnya" title="Sebelumnya">−</button>
                <button type="button" class="cabinet-mini-btn" @click="rotate(1)" aria-label="Gulungan berikutnya" title="Berikutnya">+</button>
            </div>
            <span class="cabinet-control-label">Putar Pilih</span>
        </div>

        {{-- Tuas penarik --}}
        <div class="cabinet-lever-group">
            <div class="cabinet-lever-track">
                <span class="cabinet-lever-rod" aria-hidden="true"></span>
                <button
                    type="button"
                    class="cabinet-lever-ball"
                    @click="onLeverClick()"
                    @pointerdown="onLeverPointerDown($event)"
                    @pointermove="onLeverPointerMove($event)"
                    @pointerup="onLeverPointerUp($event)"
                    @pointercancel="onLeverPointerUp($event)"
                    aria-label="Tarik tuas untuk menambah gulungan kain ke kotak"
                    title="Tarik untuk menambah kain"
                ></button>
            </div>
            <span class="cabinet-control-label">Tarik Tambah</span>
        </div>
    </div>
</div>
</div>

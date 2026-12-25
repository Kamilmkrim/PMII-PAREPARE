<?php

namespace App\Models\Concerns;

trait PunyaGambar
{
    /** URL publik gambar yang diunggah, atau null bila belum ada. */
    public function gambarUrl(): ?string
    {
        return $this->gambar ? asset('storage/' . $this->gambar) : null;
    }
}

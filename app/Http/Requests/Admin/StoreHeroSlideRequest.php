<?php

namespace App\Http\Requests\Admin;

class StoreHeroSlideRequest extends BaseHeroSlideRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->sharedRules(desktopRequired: true);
    }
}

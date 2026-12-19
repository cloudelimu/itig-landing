<?php

namespace App\Http\Requests\Admin;

class UpdateHeroSlideRequest extends BaseHeroSlideRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->sharedRules(desktopRequired: false);
    }
}

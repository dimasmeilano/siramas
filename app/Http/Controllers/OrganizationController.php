<?php

namespace App\Http\Controllers;

use App\Http\Requests\Organization\UpdateOrganizationRequest;
use App\Http\Resources\OrganizationResource;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class OrganizationController extends Controller
{
    use AuthorizesRequests;

    protected string $cacheKey = 'org:profile:v1';


    public function show()
    {
        $org = Cache::remember($this->cacheKey, 3600, fn() => Organization::query()->firstOrFail());
        $this->authorize('view', $org);
        return new OrganizationResource($org);
    }


    public function update(UpdateOrganizationRequest $req)
    {
        $org = Organization::query()->firstOrFail();
        $this->authorize('update', $org);


        $before = $org->getAttributes();
        $org->fill($req->validated());
        $org->updated_by = $req->user()->id;
        $org->save();


        Cache::forget($this->cacheKey);
        if (function_exists('activity')) {
            activity()->performedOn($org)->causedBy($req->user())
                ->withProperties(['before' => $before, 'after' => $org->getAttributes()])
                ->log('organization.updated');
        }
        return new OrganizationResource($org);
    }


    public function uploadLogo(Request $r)
    {
        $org = Organization::query()->firstOrFail();
        $this->authorize('updateMedia', $org);
        $r->validate(['logo' => 'required|image|mimes:png,jpg,jpeg,webp,svg|max:2048']);
        $path = $r->file('logo')->store('org', 'public');
        $org->logo_path = $path;
        $org->updated_by = $r->user()->id;
        $org->save();
        Cache::forget($this->cacheKey);
        return response()->json(['logo_url' => asset('storage/' . $path)]);
    }


    public function uploadMasjidPhoto(Request $r)
    {
        $org = Organization::query()->firstOrFail();
        $this->authorize('updateMedia', $org);
        $r->validate(['photo' => 'required|image|mimes:png,jpg,jpeg,webp|max:4096']);
        $path = $r->file('photo')->store('org', 'public');
        $org->masjid_photo_path = $path;
        $org->updated_by = $r->user()->id;
        $org->save();
        Cache::forget($this->cacheKey);
        return response()->json(['masjid_photo_url' => asset('storage/' . $path)]);
    }
}

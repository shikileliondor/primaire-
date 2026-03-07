<?php

namespace App\Services;

use App\Models\Eleve;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class EleveService
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Eleve::query()
            ->with('classe')
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): Eleve
    {
        return DB::transaction(fn () => Eleve::query()->create($data));
    }

    public function update(Eleve $eleve, array $data): Eleve
    {
        return DB::transaction(function () use ($eleve, $data): Eleve {
            $eleve->fill($data);
            $eleve->save();

            return $eleve->refresh();
        });
    }

    public function findOrFail(int $id): Eleve
    {
        $eleve = Eleve::query()->with('classe')->find($id);

        if ($eleve === null) {
            throw (new ModelNotFoundException())->setModel(Eleve::class, [$id]);
        }

        return $eleve;
    }

    public function delete(Eleve $eleve): void
    {
        DB::transaction(fn () => $eleve->delete());
    }
}

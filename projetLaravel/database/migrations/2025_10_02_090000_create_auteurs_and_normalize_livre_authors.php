<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auteurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom')->nullable();
            $table->string('nationalite', 100)->nullable();
            $table->date('date_naissance')->nullable();
            $table->text('biographie')->nullable();
            $table->timestamps();

            $table->unique(['prenom', 'nom']);
        });

        Schema::table('livres', function (Blueprint $table) {
            $table->foreignId('auteur_id')->nullable()->constrained('auteurs');
        });

        foreach (DB::table('livres')->select('id', 'auteur')->get() as $livre) {
            $noms = preg_split('/\s+/', trim((string) $livre->auteur), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $nom = array_pop($noms) ?: 'Inconnu';
            $prenom = implode(' ', $noms) ?: null;
            $now = now();

            DB::table('auteurs')->insertOrIgnore([
                'prenom' => $prenom,
                'nom' => $nom,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $auteurId = DB::table('auteurs')
                ->where('prenom', $prenom)
                ->where('nom', $nom)
                ->value('id');

            DB::table('livres')->where('id', $livre->id)->update(['auteur_id' => $auteurId]);
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropIndex('livres_titre_auteur_index');
        });

        Schema::table('livres', function (Blueprint $table) {
            $table->dropColumn('auteur');
            $table->index(['titre', 'auteur_id']);
        });
    }

    public function down(): void
    {
        Schema::table('livres', function (Blueprint $table) {
            $table->string('auteur')->nullable();
        });

        foreach (DB::table('livres')
            ->leftJoin('auteurs', 'livres.auteur_id', '=', 'auteurs.id')
            ->select('livres.id', 'auteurs.prenom', 'auteurs.nom')
            ->get() as $livre) {
            DB::table('livres')->where('id', $livre->id)->update([
                'auteur' => trim(($livre->prenom ?? '').' '.($livre->nom ?? '')),
            ]);
        }

        Schema::table('livres', function (Blueprint $table) {
            $table->dropIndex('livres_titre_auteur_id_index');
            $table->dropForeign(['auteur_id']);
            $table->dropColumn('auteur_id');
            $table->index(['titre', 'auteur']);
        });

        Schema::dropIfExists('auteurs');
    }
};

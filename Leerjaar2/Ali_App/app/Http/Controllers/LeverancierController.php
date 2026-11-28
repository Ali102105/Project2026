<?php

namespace App\Http\Controllers;

use App\Models\LeverancierModel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use PDOException;

class LeverancierController extends Controller
{
    private LeverancierModel $leverancierModel;

    public function __construct(
        LeverancierModel $leverancierModel
    ) {
        $this->leverancierModel = $leverancierModel;
    }

    /**
     * Userstory 1: Leveranciersoverzicht.
     */
    public function index(): View
    {
        $leveranciers = $this->leverancierModel
            ->getLeveranciers();

        return view('leveranciers.index', [
            'leveranciers' => $leveranciers
        ]);
    }

    /**
     * Userstory 1: Geleverde producten.
     */
    public function producten(
        int $leverancierId
    ): View {
        $leverancier = $this->leverancierModel
            ->getLeverancier($leverancierId);

        abort_if($leverancier === null, 404);

        $producten = $this->leverancierModel
            ->getProducten($leverancierId);

        return view('leveranciers.producten', [
            'leverancier' => $leverancier,
            'producten' => $producten
        ]);
    }

    /**
     * Userstory 2: Leveringsformulier tonen.
     */
    public function leveringFormulier(
        int $leverancierId,
        int $productId
    ): View {
        $product = $this->leverancierModel
            ->getLeveringProduct(
                $leverancierId,
                $productId
            );

        abort_if($product === null, 404);

        return view('leveranciers.levering', [
            'product' => $product
        ]);
    }

    /**
     * Userstory 2: Nieuwe levering opslaan.
     */
    public function leveringOpslaan(
        Request $request,
        int $leverancierId,
        int $productId
    ): RedirectResponse|View {

        $gegevens = $request->validate([
            'aantal' => [
                'required',
                'integer',
                'min:1',
                'max:65535'
            ],
            'datum_eerst_volgende_levering' => [
                'required',
                'date_format:Y-m-d'
            ]
        ]);

        $product = $this->leverancierModel
            ->getLeveringProduct(
                $leverancierId,
                $productId
            );

        abort_if($product === null, 404);

        $resultaat = $this->leverancierModel
            ->voegLeveringToe(
                $leverancierId,
                $productId,
                (int) $gegevens['aantal'],
                $gegevens['datum_eerst_volgende_levering']
            );

        /**
         * Unhappy flow:
         * Product wordt niet meer geproduceerd.
         */
        if ($resultaat === 'inactief') {
            return view('leveranciers.levering', [
                'product' => $product,
                'nietMeerGeproduceerd' => true
            ]);
        }

        abort_if($resultaat !== 'gelukt', 404);

        /**
         * Happy flow:
         * Terug naar geleverde producten.
         */
        return redirect()
            ->route('leveranciers.producten', $leverancierId)
            ->with(
                'succes',
                'De nieuwe levering is opgeslagen en de voorraad is verhoogd.'
            );
    }

    public function wijzigenOverzicht(Request $request): View
    {
        $pagina = max(1, (int) $request->query('page', 1));
        $limit = 4;
        $offset = ($pagina - 1) * $limit;

        $resultaat = $this->leverancierModel
            ->getLeveranciersPagination($limit, $offset);

        $totaal = $this->leverancierModel
            ->getAantalLeveranciers();

        $leveranciers = new LengthAwarePaginator(
            $resultaat,
            $totaal,
            $limit,
            $pagina,
            ['path' => $request->url()]
        );

        return view('leveranciers.wijzigen-overzicht', [
            'leveranciers' => $leveranciers
        ]);
    }

    public function details(int $leverancierId): View
    {
        $leverancier = $this->leverancierModel
            ->getLeverancierDetails($leverancierId);

        abort_if($leverancier === null, 404);

        return view('leveranciers.details', [
            'leverancier' => $leverancier
        ]);
    }

    public function wijzigen(int $leverancierId): View
    {
        $leverancier = $this->leverancierModel
            ->getLeverancierDetails($leverancierId);

        abort_if($leverancier === null, 404);

        return view('leveranciers.wijzigen', [
            'leverancier' => $leverancier
        ]);
    }

    public function wijzigOpslaan(
        Request $request,
        int $leverancierId
    ): View {
        $gegevens = $request->validate([
            'Naam' => 'required|string|max:50',
            'ContactPersoon' => 'required|string|max:50',
            'LeverancierNummer' => 'required|string|max:11',
            'Mobiel' => [
                'required',
                'string',
                'max:11',
                function ($attribute, $value, $fail) {
                    if (!$this->leverancierModel->isMobielGeldig($value)) {
                        $fail('Het mobiele nummer is ongeldig.');
                    }
                }
            ],
            'Straat' => 'required|string|max:100',
            'Huisnummer' => 'required|string|max:10',
            'Postcode' => 'required|string|max:10',
            'Stad' => 'required|string|max:100'
        ]);

        $leverancier = $this->leverancierModel
            ->getLeverancierDetails($leverancierId);

        abort_if($leverancier === null, 404);

        try {
            $this->leverancierModel
                ->wijzigLeverancier($leverancierId, $gegevens);

            $melding = 'De wijzigingen zijn doorgevoerd';
            $succes = true;

        } catch (PDOException $e) {

            $melding = 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens';

            $succes = false;
        }

        return view('leveranciers.melding', [
            'leverancierId' => $leverancierId,
            'melding' => $melding,
            'succes' => $succes
        ]);
    }
}

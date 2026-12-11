<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;

class ToolController extends Controller
{
    private function meta(string $key): array
    {
        $locale = app()->getLocale();
        $map = [
            'index' => [
                'en' => ['China Sourcing Calculators & QC Tools (ISO 2859-1, DDP, CBM)', 'Free engineering calculators for China buyers: ISO 2859-1 AQL 2.5 sample size, FOB-to-DDP landed cost & margin, and 20GP/40HQ container CBM load.'],
                'de' => ['China-Beschaffungsrechner & QS-Tools (AQL 2.5, DDP, CBM)', 'Kostenlose Kalkulatoren für DACH-Einkäufer: ISO 2859-1 AQL-Stichprobe, FOB-zu-DDP-Einstandspreis und 20GP/40HQ-Container-Beladung.'],
                'es' => ['Calculadoras de Compras en China (AQL 2.5, DDP, CBM)', 'Herramientas gratuitas para importadores: tamaño de muestra AQL 2.5, coste puesto DDP desde FOB y cálculo de contenedores CBM.'],
                'fr' => ['Outils d’achat en Chine : Calculateur AQL 2.5, DDP & CBM', 'Calculateurs gratuits pour acheteurs B2B : échantillonnage ISO 2859-1 AQL 2.5, coût rendu DDP depuis FOB et chargement conteneur CBM.'],
                'it' => ['Strumenti Acquisti Cina: Calcolatore AQL 2.5, DDP e CBM', 'Calcolatori gratuiti per buyer B2B: campionamento ISO 2859-1 AQL 2.5, costo sbarcato DDP da FOB e carico container CBM.'],
                'pt' => ['Calculadoras de Importação da China (AQL 2.5, DDP, CBM)', 'Ferramentas gratuitas para importadores: amostra ISO 2859-1 AQL 2.5, custo desembarcado DDP e cubagem CBM em contêiner.'],
                'ru' => ['Калькуляторы закупок в Китае: AQL 2.5, DDP и объём CBM', 'Бесплатные инженерные калькуляторы: выборка по ISO 2859-1 AQL 2.5, расчёт себестоимости FOB→DDP и загрузка контейнеров 20GP/40HQ.'],
                'ar' => ['أدوات وحاسبات الاستيراد من الصين (AQL 2.5، DDP، CBM)', 'حاسبات مجانية للمشترين: حجم العينة ISO 2859-1 AQL 2.5، التكلفة الواصلة DDP من FOB، وحساب سعة الحاويات CBM.'],
            ],
            'aql' => [
                'en' => ['AQL 2.5 Sample Size Calculator (ISO 2859-1:1999) | China QC', 'Calculate exact ISO 2859-1 inspection sample size, Accept and Reject numbers for AQL 0.65 to 6.5 across Level I, II, and III.'],
                'de' => ['AQL 2,5 Stichprobenrechner (ISO 2859-1:1999) | China-Inspektion', 'Berechnen Sie Stichprobenumfang, Annahme- und Rückweisungszahlen nach ISO 2859-1 für AQL 0,65 bis 6,5 (Stufe I, II, III).'],
                'es' => ['Calculadora AQL 2.5 (ISO 2859-1:1999) | Control de Calidad China', 'Calcula el tamaño de muestra exacto y límites de aceptación/rechazo ISO 2859-1 para inspecciones AQL en China.'],
                'fr' => ['Calculateur d’échantillonnage AQL 2.5 (ISO 2859-1) | Contrôle Chine', 'Calculez la taille d’échantillon exacte et les seuils d’acceptation/rejet ISO 2859-1 pour vos inspections en Chine.'],
                'it' => ['Calcolatore AQL 2.5 (ISO 2859-1:1999) | Controllo Qualità Cina', 'Calcola la dimensione esatta del campione e le soglie di accettazione/rifiuto ISO 2859-1 per ispezioni in Cina.'],
                'pt' => ['Calculadora AQL 2.5 (ISO 2859-1:1999) | Inspeção na China', 'Calcule o tamanho exato da amostra e limites de aceitação/rejeição ISO 2859-1 para inspeções na China.'],
                'ru' => ['Калькулятор выборки AQL 2.5 (ISO 2859-1) | Инспекция в Китае', 'Точный расчёт объёма выборки, приёмочного и браковочного чисел по стандарту ISO 2859-1 для инспекций в Китае.'],
                'ar' => ['حاسبة حجم العينة AQL 2.5 (معيار ISO 2859-1) | فحص الجودة', 'احسب حجم العينة الدقيق وأرقام القبول والرفض وفق معيار ISO 2859-1 لفحص البضائع في الصين.'],
            ],
            'landed_cost' => [
                'en' => ['China FOB to DDP Landed Cost & Margin Calculator (2026)', 'Calculate true per-unit landed cost, import duty, freight share, and gross margin when importing from Chinese factories.'],
                'de' => ['China FOB zu DDP Einstandspreis- & Margenrechner (2026)', 'Berechnen Sie den realen Stück-Einstandspreis inkl. Fracht, Zoll, Einfuhrumsatzsteuer und Bruttomarge beim China-Import.'],
                'es' => ['Calculadora de Coste Puesto DDP desde FOB China y Margen (2026)', 'Calcula el coste unitario real puesto en destino, aranceles, flete y margen bruto al importar de fábricas en China.'],
                'fr' => ['Calculateur Coût Rendu DDP depuis FOB Chine & Marge (2026)', 'Calculez le coût unitaire rendu réel, les droits de douane, le fret et la marge brute pour vos achats en Chine.'],
                'it' => ['Calcolatore Costo Sbarcato DDP da FOB Cina e Margine (2026)', 'Calcola il costo unitario reale sbarcato, dazi, nolo e margine lordo per importazioni da fabbriche cinesi.'],
                'pt' => ['Calculadora de Custo Desembarcado DDP da China e Margem (2026)', 'Calcule o custo unitário real posto no destino, impostos, frete e margem bruta ao importar da China.'],
                'ru' => ['Калькулятор себестоимости FOB→DDP и маржи из Китая (2026)', 'Расчёт реальной цены единицы товара на складе с учётом фрахта, пошлины, НДС, инспекции и валовой маржи.'],
                'ar' => ['حاسبة التكلفة الواصلة DDP من FOB الصين وهامش الربح (2026)', 'احسب التكلفة الفعلية للوحدة شاملة الشحن والجمارك والفحص وهامش الربح عند الاستيراد من الصين.'],
            ],
            'cbm' => [
                'en' => ['CBM & Container Load Calculator (20GP / 40GP / 40HQ) | China Freight', 'Calculate total carton CBM, gross weight, container utilization %, and LCL vs 20GP/40HQ recommendation.'],
                'de' => ['CBM- & Container-Beladungsrechner (20GP / 40GP / 40HQ)', 'Berechnen Sie Gesamtvolumen in CBM, Bruttogewicht, Containerauslastung und LCL- vs. FCL-Empfehlung.'],
                'es' => ['Calculadora CBM y Carga de Contenedores (20GP / 40GP / 40HQ)', 'Calcula el volumen total en CBM, peso bruto, porcentaje de llenado y recomendación LCL vs FCL.'],
                'fr' => ['Calculateur CBM & Chargement Conteneur (20GP / 40GP / 40HQ)', 'Calculez le volume total en CBM, le poids brut, le taux de remplissage et le choix LCL ou FCL.'],
                'it' => ['Calcolatore CBM e Carico Container (20GP / 40GP / 40HQ)', 'Calcola il volume totale in CBM, il peso lordo, la saturazione del container e la scelta tra LCL e FCL.'],
                'pt' => ['Calculadora CBM e Lotação de Contêiner (20GP / 40GP / 40HQ)', 'Calcule o volume total em CBM, peso bruto, ocupação do contêiner e recomendação entre LCL e FCL.'],
                'ru' => ['Калькулятор CBM и загрузки контейнеров (20GP / 40GP / 40HQ)', 'Расчёт общего объёма в кубометрах (CBM), веса брутто и процента заполнения контейнеров 20GP, 40GP и 40HQ.'],
                'ar' => ['حاسبة الحجم CBM وتحميل الحاويات (20GP / 40GP / 40HQ)', 'احسب إجمالي الحجم CBM والوزن الإجمالي ونسبة امتلاء الحاوية والاختيار بين LCL والحاوية الكاملة.'],
            ],
        ];
        return $map[$key][$locale] ?? $map[$key]['en'];
    }

    private function buildSeo(string $routeName, string $key): array
    {
        [$title, $desc] = $this->meta($key);
        $alternates = [];
        foreach (config('site.locales', ['en']) as $loc) {
            $alternates[$loc] = localized_route($routeName, [], $loc);
        }
        $canonical = localized_route($routeName);

        // 工具页也补面包屑（此前 /tools 完全没有 BreadcrumbList）
        $crumbs = [
            ['name' => __('site.nav.home'), 'url' => localized_route('home')],
        ];
        if ($routeName === 'tools.index') {
            $crumbs[] = ['name' => $title, 'url' => $canonical];
        } else {
            $crumbs[] = ['name' => __('site.nav.tools') !== 'site.nav.tools'
                ? __('site.nav.tools')
                : 'Tools', 'url' => localized_route('tools.index')];
            $crumbs[] = ['name' => $title, 'url' => $canonical];
        }

        return [
            'title' => $title . ' | ' . site_name(),
            'description' => $desc,
            'canonical' => $canonical,
            'alternates' => $alternates,
            'breadcrumbs' => $crumbs,
            'og' => [
                'title' => $title,
                'description' => $desc,
                'type' => 'website',
                'url' => $canonical,
                'image' => asset('images/og/page-tools.jpg'),
            ],
        ];
    }

    private function appSchema(string $name, string $desc, string $url): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => $name,
            'description' => $desc,
            'url' => $url,
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'All',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
        ];
    }

    public function index()
    {
        $seo = $this->buildSeo('tools.index', 'index');
        return view('tools.index', [
            'seo' => $seo,
            'jsonLd' => $this->appSchema($seo['title'], $seo['description'], $seo['canonical']),
        ]);
    }

    public function aql()
    {
        $seo = $this->buildSeo('tools.aql', 'aql');
        return view('tools.aql', [
            'seo' => $seo,
            'jsonLd' => $this->appSchema($seo['title'], $seo['description'], $seo['canonical']),
        ]);
    }

    public function landedCost()
    {
        $seo = $this->buildSeo('tools.landed_cost', 'landed_cost');
        return view('tools.landed-cost', [
            'seo' => $seo,
            'jsonLd' => $this->appSchema($seo['title'], $seo['description'], $seo['canonical']),
        ]);
    }

    public function cbm()
    {
        $seo = $this->buildSeo('tools.cbm', 'cbm');
        return view('tools.cbm', [
            'seo' => $seo,
            'jsonLd' => $this->appSchema($seo['title'], $seo['description'], $seo['canonical']),
        ]);
    }
}

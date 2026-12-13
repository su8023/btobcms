<?php

// 钱页正文（8 语）。由 tr_money.py 生成，勿手改 HTML 结构。
return [
    'sourcing_agent_h1' => "Agent d'achat en Chine : vérification, contrat et sécurisation du paiement",
    'verify_supplier_h1' => "Vérifier un fournisseur chinois avant de payer : checklist en 12 points",
    'link_sourcing' => "Agent d'achat en Chine : vérification et paiement",
    'link_verify' => "Vérifier un fournisseur chinois : 12 points",
    'sourcing_agent_body' => <<<'HTML'
<p class="lede">Un agent d'approvisionnement en Chine ne vaut ses honoraires que s'il peut prouver par écrit trois choses : qui est juridiquement l'usine, qui détient l'argent et qui répond de la responsabilité quand le carton ne correspond pas. Cette page détaille les étapes de vérification, le déroulement d'une commande sur 1688, les circuits de paiement, les seuils AQL et les clauses contractuelles qui déterminent si une première commande passe ou casse.</p>

<h2>Ce que fait réellement un agent d'approvisionnement en Chine — et les trois choses qu'il ne peut pas faire</h2>
<p><strong>Réponse courte :</strong> Un agent d'achats en Chine prélève 5 à 10 % de la valeur de la commande et ne se justifie que s'il documente l'identité légale de l'usine, conserve votre paiement sous séquestre et désigne qui répond quand la marchandise échoue au contrôle AQL 2.5. Les quatre étapes qu'un acheteur ne peut pas mener depuis l'étranger sont la recherche de fournisseurs, la négociation du prix et du MOQ, l'inspection avant expédition et la consolidation d'export.</p>

<p>Un agent d'approvisionnement pilote les quatre étapes qu'un acheteur ne peut pas mener depuis l'étranger : l'identification des fournisseurs, la négociation des prix et du MOQ, l'inspection avant expédition et le groupage à l'export. Tout le reste — le design, la décision d'outillage, la marque, la validation du paiement final — reste du ressort de l'acheteur.</p>
<p>Il ne peut pas, par contrat, effacer votre responsabilité produit ; il ne peut pas rendre une usine honnête en promettant de « garder un œil dessus » ; et il ne peut pas récupérer un argent déjà sorti de votre compte sans contrat ni traçabilité documentaire. Ces trois limites expliquent pourquoi les étapes de vérification ci-dessous comptent plus que le taux de commission.</p>
<p>Ce qu'un agent compétent livre concrètement : trois à cinq usines vérifiées par produit au lieu de trente résultats de recherche, une décomposition des coûts qui distingue matière, main-d'œuvre, outillage et emballage, un rapport d'inspection avec le décompte des défauts selon un plan AQL, et un plan de groupage qui évite que cinq fournisseurs expédient cinq cartons à moitié vides.</p>

<h2>Comment vérifier un agent d'approvisionnement en 30 minutes</h2>
<p>Cinq vérifications éliminent l'essentiel du risque avant tout transfert : l'entité juridique, la relation avec l'usine, la capacité d'inspection, le compte de paiement et la prise de références. Chacune prend cinq minutes ou moins, et aucune ne requiert l'autorisation de l'agent.</p>
<ul>
<li><strong>Entité juridique.</strong> Demandez la licence d'exploitation (营业执照) et le code de crédit social unifié à 18 caractères (统一社会信用代码). Recherchez ce code sur le registre national du crédit (gsxt.gov.cn) ainsi que sur 企查查 ou 天眼查. Vérifiez le périmètre d'activité enregistré (经营范围), la date d'immatriculation et si l'entreprise figure au 经营异常名录 (liste des anomalies d'exploitation).</li>
<li><strong>Relation avec l'usine.</strong> Demandez avec quelles usines il travaille pour votre catégorie, puis demandez la licence d'exploitation de l'usine elle-même — pas celle de l'agent. Un agent incapable de présenter une licence d'usine ne fait que revendre une annonce de place de marché.</li>
<li><strong>Capacité d'inspection.</strong> Demandez qui réalise l'inspection : son propre service qualité ou un tiers comme SGS, TÜV ou Bureau Veritas. Demandez un rapport d'inspection anonymisé issu d'une commande précédente. Un rapport sans taille de lot, taille d'échantillon, décompte des défauts et photos n'est qu'un document marketing.</li>
<li><strong>Compte de paiement.</strong> Le nom du compte bancaire doit correspondre au nom de la société figurant sur la licence, caractère pour caractère. Les comptes personnels, les comptes « de la société d'un ami » et les comptes domiciliés dans un pays tiers sans contrat à l'appui constituent le schéma de perte le plus fréquemment rapporté par les acheteurs.</li>
<li><strong>Prise de références.</strong> Demandez deux acheteurs ayant commandé au cours des six derniers mois et appelez-les. Demandez-leur ce qui a mal tourné, pas ce qui a bien fonctionné.</li>
</ul>

<h2>Quatre modèles d'honoraires — et ce que chacun dissimule</h2>
<p>Les agents facturent de quatre façons principales, et le modèle révèle où se situe leur intérêt. Demandez lequel ils appliquent avant de comparer deux devis, car un devis en pourcentage et un devis à forfait ne sont pas le même produit.</p>
<table>
<thead><tr><th>Modèle</th><th>Mode de facturation</th><th>Incitation créée</th><th>Question à poser</th></tr></thead>
<tbody>
<tr><td>Commission sur la valeur de commande</td><td>Un pourcentage ajouté à la facture de l'usine</td><td>Plus la commande est élevée, plus les honoraires augmentent</td><td>La commission s'ajoute-t-elle au prix usine ou est-elle prélevée sur celui-ci ?</td></tr>
<tr><td>Forfait par commande</td><td>Montant fixe par bon de commande ou par expédition</td><td>Neutre vis-à-vis du volume ; peut inciter à pousser les volumes</td><td>Qu'est-ce qui est inclus — uniquement le sourcing, ou aussi l'inspection et le groupage ?</td></tr>
<tr><td>Forfait mensuel</td><td>Honoraires fixes par mois pour un travail de sourcing actif</td><td>Stable ; adapté si vous commandez chaque mois</td><td>Que se passe-t-il un mois sans commande ?</td></tr>
<tr><td>Ristourne de l'usine (commission occulte)</td><td>Versée par l'usine sur le prix devisé</td><td>L'agent gagne plus avec l'usine qui paie le plus</td><td>Acceptez-vous des ristournes de la part des fournisseurs ? Les divulguerez-vous par écrit ?</td></tr>
</tbody>
</table>
<p>Le modèle de la ristourne est celui que les acheteurs ne voient pas. Une usine qui verse une ristourne doit la récupérer quelque part, généralement dans le prix unitaire ou dans le grade de la matière. Si un agent refuse d'attester par écrit qu'aucune ristourne n'est perçue, considérez le prix usine annoncé comme non vérifié.</p>
<p>Pour une comparaison directe entre achat en direct, achat via une plateforme et achat via un agent, voir <a href="/blog/agent-vs-direct">agent, usine en direct ou plateforme</a> ; pour comprendre comment se structurent les marges cachées, voir <a href="/blog/transparent-pricing-vs-hidden-kickbacks-china-sourcing-agent-guide">honoraires transparents ou commissions occultes</a>.</p>

<h2>Le processus 1688, étape par étape</h2>
<p>Un achat sur 1688 comporte six étapes, et chacune se clôt par un document que vous devez détenir avant le début de la suivante. Les commandes échouent dans les intervalles entre les étapes, pas à l'intérieur de celles-ci.</p>
<table>
<thead><tr><th>Étape</th><th>Ce qui se passe</th><th>Document à conserver</th><th>Votre point de contrôle</th></tr></thead>
<tbody>
<tr><td>1. Cahier des charges</td><td>Spécifications, quantité, prix cible, emballage, exigences de certification</td><td>Fiche de spécifications écrite avec tolérances</td><td>Le cahier des charges est assez précis pour être chiffré</td></tr>
<tr><td>2. Sourcing</td><td>L'agent présélectionne 3 à 5 fournisseurs, vérifie les licences et les photos d'usine</td><td>Tableau comparatif des fournisseurs avec numéros de licence</td><td>Au moins deux usines réelles, pas des sociétés de négoce</td></tr>
<tr><td>3. Devis</td><td>Prix unitaire, MOQ, outillage, délai de production, incoterm</td><td>Facture proforma (PI) avec coordonnées bancaires</td><td>Le nom du compte bancaire de la PI correspond à celui de la licence</td></tr>
<tr><td>4. Échantillon</td><td>Échantillon produit et expédié ; commentaires recueillis</td><td>Fiche de validation d'échantillon avec photos et dimensions</td><td>Échantillon de référence signé et scellé par les deux parties</td></tr>
<tr><td>5. Production</td><td>Matières achetées, ligne planifiée, contrôles en cours de production</td><td>Photos ou vidéos de production hebdomadaires</td><td>Les photos montrent votre produit, pas une ligne de production générique</td></tr>
<tr><td>6. Inspection et expédition</td><td>Inspection AQL, rapport de défauts, groupage, réservation du fret</td><td>Rapport d'inspection avec données AQL, liste de colisage, B/L</td><td>Nombre de défauts inférieur au seuil d'acceptation avant paiement du solde</td></tr>
</tbody>
</table>
<p>Pour aller plus loin sur les mécanismes de 1688 — quantités minimales, notes des vendeurs et utilisation des commandes d'échantillons pour nouer une relation avec une usine — voir <a href="/blog/1688-sourcing-aql-2-5-quality-control-fbm-prep-workflow">sourcing sur 1688 avec AQL 2.5</a>.</p>
<h2>Paiement : comment les fonds doivent circuler</h2>
<p>Le mode de paiement détermine vos possibilités de recouvrement bien plus que n'importe quelle promesse faite dans une conversation. La règle est simple : plus le canal de paiement peut être annulé ou bloqué, plus vous conservez de levier.</p>
<table>
<thead><tr><th>Méthode</th><th>Protection</th><th>À utiliser quand</th><th>Risque principal</th></tr></thead>
<tbody>
<tr><td>T/T 30% d'acompte / 70% contre copie du B/L</td><td>Faible une fois l'acompte versé</td><td>Commandes récurrentes avec une usine vérifiée</td><td>Perte de l'acompte si l'usine ne livre jamais</td></tr>
<tr><td>L/C à vue</td><td>Élevée — les documents doivent être conformes</td><td>Commande supérieure à environ USD 30,000</td><td>Des divergences entraînent un refus ; des frais bancaires s'appliquent</td></tr>
<tr><td>Séquestre de la plateforme / Trade Assurance</td><td>Moyenne — uniquement pendant la fenêtre de litige</td><td>Premières commandes passées sur la plateforme</td><td>Les paiements hors plateforme annulent la protection</td></tr>
<tr><td>Paiement intégral à l'avance</td><td>Aucune</td><td>Presque jamais, sauf pour les échantillons</td><td>Exposition totale au risque de non-livraison</td></tr>
</tbody>
</table>
<p>Trois habitudes de paiement évitent la plupart des pertes : ne payer que sur un compte dont le nom correspond à la licence, ne jamais fractionner un paiement vers un second compte « de collecte » communiqué plus tard par messagerie, et conserver le solde jusqu'à ce que le rapport d'inspection soit entre vos mains. Pour les structures de délais et le mécanisme des frais, voir les <a href="/blog/payment-terms">conditions de paiement</a> et les <a href="/blog/bank-fees">frais bancaires et de change cachés</a>.</p>

<h2>Inspection avant expédition : le plan AQL en chiffres</h2>
<p>Une inspection sans plan AQL produit un avis, pas une décision. Le plan fixe la taille de l'échantillon et les seuils d'acceptation et de refus avant que quiconque ne mette les pieds sur la ligne, ce qui élimine la contestation qui suit un mauvais rapport.</p>
<p>Selon l'ISO 2859-1, niveau d'inspection général II, échantillonnage simple, inspection normale, un AQL de 2.5 pour les défauts majeurs donne les chiffres suivants :</p>
<table>
<thead><tr><th>Taille du lot (unités)</th><th>Taille de l'échantillon</th><th>Accepter (Ac)</th><th>Refuser (Re)</th></tr></thead>
<tbody>
<tr><td>501 – 1,200</td><td>80</td><td>5</td><td>6</td></tr>
<tr><td>1,201 – 3,200</td><td>125</td><td>7</td><td>8</td></tr>
<tr><td>3,201 – 10,000</td><td>200</td><td>10</td><td>11</td></tr>
<tr><td>10,001 – 35,000</td><td>315</td><td>14</td><td>15</td></tr>
<tr><td>35,001 – 150,000</td><td>500</td><td>21</td><td>22</td></tr>
</tbody>
</table>
<p>Une répartition courante consiste à retenir AQL 2.5 pour les défauts majeurs et AQL 4.0 pour les défauts mineurs, les défauts critiques étant acceptés à zéro. Inscrivez cette répartition dans la commande, et pas seulement dans la réservation d'inspection — l'inspection ne fait appliquer que ce que la commande précise. Pour la théorie de l'échantillonnage et des exemples concrets, voir <a href="/blog/aql-in-practice">AQL 2.5 expliqué</a>, et pour choisir un cabinet d'inspection, voir <a href="/blog/third-party-inspection">SGS, TÜV ou Bureau Veritas</a>.</p>

<h2>Regroupement et conditions d'expédition : EXW, FOB, CIF, DDP</h2>
<p>Cinq fournisseurs qui expédient séparément peuvent coûter plus cher en fret que ce que les marchandises font économiser. Le regroupement — réunir plusieurs commandes dans un seul entrepôt, un seul standard de carton, une seule réservation — constitue généralement la plus grosse économie cachée d'un programme de sourcing la première année.</p>
<table>
<thead><tr><th>Incoterm</th><th>Vendeur prend en charge</th><th>Acheteur prend en charge</th><th>Idéal pour</th></tr></thead>
<tbody>
<tr><td>EXW</td><td>La mise à disposition des marchandises à l'usine</td><td>Tout à partir du chargement</td><td>Les acheteurs disposant de leur propre transitaire en Chine</td></tr>
<tr><td>FOB</td><td>Le dédouanement export et le chargement au port convenu</td><td>Le fret maritime, l'assurance, le dédouanement import</td><td>La plupart des premières commandes ; la visibilité tarifaire la plus claire</td></tr>
<tr><td>CIF</td><td>Le fret et l'assurance jusqu'au port de destination</td><td>Le dédouanement import et la livraison intérieure</td><td>Les acheteurs qui veulent un prix unique tout en gardant la main sur les douanes</td></tr>
<tr><td>DDP</td><td>Tout, droits de douane et livraison inclus</td><td>Rien jusqu'à la livraison à domicile</td><td>Petits colis, réapprovisionnement e-commerce, acheteurs sans importateur de référence</td></tr>
</tbody>
</table>
<p>Demandez des devis FOB et DDP côte à côte. L'écart montre ce que coûte réellement la couche fret et droits de douane, et il révèle la marge qu'un agent ajoute lorsqu'il ne propose que du DDP. Pour savoir où va le prix unitaire, voir <a href="/blog/landed-cost">le détail du coût rendu</a>.</p>

<h2>Contrats, outillage et propriété intellectuelle : les quatre clauses qui comptent</h2>
<p>Quatre clauses déterminent qui possède quoi à la fin de la relation : la propriété de l'outillage, la cession de PI, la norme de qualité par référence et le lieu de règlement des litiges. Sans elles, un moule payé reste à l'usine et votre design reste le leur en pratique.</p>
<ul>
<li><strong>Propriété et transfert de l'outillage.</strong> Précisez que le moule est la propriété de l'acheteur, indiquez le numéro de moule et exigez sa remise sur demande après paiement. Voir <a href="/blog/ip-mold-ownership">la propriété des moules</a>.</li>
<li><strong>Cession de PI et NDA.</strong> Couvrez les plans, les maquettes d'emballage et les droits photographiques, le NDA étant signé avant le partage du premier plan. Voir <a href="/blog/nda-designs">le NDA pour les fabricants chinois</a>.</li>
<li><strong>Norme de qualité par référence.</strong> Nommez la norme d'inspection, le niveau AQL et l'échantillon de référence (golden sample). Sans référence, la « bonne qualité » n'est pas opposable.</li>
<li><strong>Lieu de règlement des litiges et mesures correctives.</strong> Nommez l'organisme d'arbitrage ou le tribunal, ainsi que les mesures correctives — reprise, remplacement ou avoir — avec un délai pour chacune. Voir <a href="/blog/buyer-contract-clauses">12 clauses contractuelles</a>.</li>
</ul>
<h2>Les signaux d'alerte les plus souvent signalés par les acheteurs</h2>
<p>Sur 2 546 messages d'acheteurs collectés dans des communautés de sourcing, d'Alibaba, de 1688 et d'importateurs, la même poignée de signaux précède presque chaque perte. Ils sont comportementaux, pas techniques — c'est pourquoi ils passent facilement inaperçus dans un fil de discussion cordial.</p>
<ul>
<li>Un compte bancaire au nom d'une personne physique, ou un compte « appartenant à la société d'un ami », généralement communiqué après l'accord sur le prix.</li>
<li>Un prix 30–40 % inférieur à tous les autres devis pour la même spécification, sans explication sur ce qui a été retiré.</li>
<li>Un refus d'inspection par un tiers, ou une proposition d'« envoyer des photos à la place ».</li>
<li>Une société immatriculée depuis moins de douze mois, dont le périmètre d'activité ne comporte aucune activité de fabrication.</li>
<li>Une pression pour payer la totalité avant validation de l'échantillon, présentée comme un « créneau de production » qui expire le jour même.</li>
<li>Un contact uniquement via une application de messagerie, sans adresse e-mail professionnelle et sans PI signée.</li>
</ul>
<p>Le cas le plus coûteux de l'échantillon : un acompte de 35 000 USD versé sur une commande de 119 000 USD, deux ans sans la moindre expédition. Le paiement a été dirigé vers un compte qui ne correspondait pas à la société nommée sur la PI.</p>

<h2>Un calendrier réaliste de six semaines pour une première commande</h2>
<p>Six semaines entre le brief et le carton expédié, c'est réalisable lorsque la spécification est figée dès le premier jour. Les retards viennent presque toujours de modifications de la spécification après l'échantillonnage, pas de la vitesse de l'usine.</p>
<table>
<thead><tr><th>Semaine</th><th>Jalon</th><th>Conditions à remplir pour continuer</th></tr></thead>
<tbody>
<tr><td>1</td><td>Cahier des charges, prix cible, présélection de fournisseurs</td><td>Trois licences d'exploitation d'usine collectées et vérifiées</td></tr>
<tr><td>2</td><td>Devis comparés, PI signée, échantillon commandé</td><td>Le nom du compte correspond à la licence ; frais d'échantillon réglés</td></tr>
<tr><td>3–4</td><td>Échantillon validé, échantillon de référence scellé, outillage lancé si nécessaire</td><td>Validation écrite avec photos et dimensions</td></tr>
<tr><td>5</td><td>Production, points photo hebdomadaires</td><td>Les photos montrent la commande réelle, pas une référence de catalogue</td></tr>
<tr><td>6</td><td>Inspection AQL, rapport de défauts, réservation du fret, solde payé contre copie du B/L</td><td>Défauts dans la limite du seuil d'acceptation</td></tr>
</tbody>
</table>
<p>L'outillage ajoute 25–40 jours en amont de ce calendrier, et le Nouvel An chinois ajoute deux à quatre semaines autour de l'arrêt des usines. Consultez <a href="/blog/spring-festival-planning">la planification du Festival du printemps</a> avant de vous engager sur une date de livraison au premier trimestre.</p>

<h2>Les questions que posent les acheteurs avant la première commande</h2>

<h3>Combien facture un agent de sourcing en Chine ?</h3>
<p>Les agents facturent selon l'un des quatre modèles suivants : un pourcentage de la valeur de la commande, des honoraires fixes par commande, un forfait mensuel ou une ristourne versée par l'usine. Il n'existe pas de tarif unique dans le secteur, car le périmètre varie : sourcing seul, sourcing avec inspection, ou consolidation et expédition complètes. Demandez quel modèle s'applique et si les honoraires s'ajoutent au prix usine ou en sont déduits, puis comparez deux agents sur un périmètre identique.</p>

<h3>Peut-on sourcer sur 1688 sans compte bancaire chinois ?</h3>
<p>Oui, via un agent ou un service de consolidation qui paie le vendeur pour votre compte et expédie à votre transitaire. Impossible de finaliser un paiement sur 1688 sans moyen de paiement domestique ; la solution pratique est donc un compte agent avec une trace écrite des sommes versées à chaque vendeur.</p>

<h3>Comment savoir si l'agent n'applique pas une marge cachée ?</h3>
<p>Demandez la facture d'usine ou l'historique de commande 1688 pour chaque achat, ainsi qu'une attestation écrite qu'aucune ristourne d'usine n'est prélevée. Si l'agent ne communique qu'un prix rendu final sans détail des coûts, la marge est invérifiable par construction.</p>

<h3>Une licence d'exploitation chinoise suffit-elle à prouver qu'une usine existe ?</h3>
<p>Non. La licence prouve l'existence d'une entité juridique, pas qu'elle fabrique votre produit. Vérifiez que le périmètre d'activité enregistré inclut une activité de production ou de transformation, puis comparez l'adresse enregistrée avec celle de la vidéo d'usine et des documents d'export.</p>

<h3>Quel acompte est habituel sur une première commande ?</h3>
<p>Un acompte de 30 % et 70 % contre copie du connaissement est la structure la plus courante avec une usine vérifiée sur un produit reproductible. Pour une première commande avec un nouveau fournisseur, on opte parfois pour un lot d'essai plus petit plutôt qu'un acompte plus élevé : une commande initiale réduite coûte généralement moins cher qu'un litige plus important.</p>

<h3>Qui doit émettre la facture : l'agent ou l'usine ?</h3>
<p>L'entité qui reçoit votre argent doit émettre la facture, et son nom doit correspondre à celui du compte bancaire. Si l'agent encaisse le paiement mais que la facture émane d'une usine que vous n'avez jamais vérifiée, vous n'avez aucune relation contractuelle avec la partie qui détient vos fonds.</p>

<h3>Combien de temps prend une inspection avant expédition ?</h3>
<p>Une inspection AQL standard prend une journée ouvrable sur site pour la plupart des biens de consommation, plus un à deux jours pour le rapport. Planifiez-la une fois la production terminée et emballée, pas pendant que la ligne tourne encore, sinon l'échantillon ne peut pas être prélevé sur le lot fini.</p>

<h3>Que se passe-t-il si les marchandises échouent à l'inspection ?</h3>
<p>La commande n'est pas payée intégralement et l'usine choisit entre retouche, remplacement et avoir. Ce choix n'existe que si le bon de commande précise à l'avance la norme AQL et le recours prévu. Voir <a href="/blog/quality-escalation">l'escalade des réclamations qualité</a> pour la séquence d'escalade.</p>

<h3>L'agent peut-il retenir mes moules si nous cessons de travailler ensemble ?</h3>
<p>Uniquement si le contrat le prévoit. Une clause de propriété des moules qui mentionne le numéro du moule et impose sa restitution sur demande, c'est la différence entre être propriétaire de vos outillages et en louer l'accès. Voir <a href="/blog/ip-mold-ownership">propriété et transfert des moules</a>.</p>

<h3>Quelle solution est la moins chère : agent, plateforme ou usine en direct ?</h3>
<p>L'usine en direct est la moins chère à l'unité et la plus coûteuse en cas d'erreur ; une plateforme est la moins chère pour démarrer et la plus faible en termes de responsabilité ; un agent coûte le plus cher à l'unité et absorbe le travail de coordination. La bonne réponse dépend de votre contrainte principale : le prix, le délai ou le risque. Voir <a href="/blog/agent-vs-direct">la comparaison des coûts</a>.</p>

<h2>Prochaine étape</h2>
<p>Envoyez la spécification produit, la quantité cible et le port de destination. Nous vous renvoyons une présélection d'usines vérifiées avec leurs numéros de licence, un détail des coûts et un plan d'inspection incluant les valeurs AQL — généralement sous 24 heures les jours ouvrés. <a href="/contact">Envoyez votre cahier des charges</a> ou parcourez la <a href="/products">bibliothèque de produits en marque blanche</a> pour partir d'une spécification connue.</p>
HTML,
    'verify_supplier_body' => <<<'HTML'
<p class="lede">Douze vérifications, environ quatre-vingt-dix minutes de travail, et vous pouvez distinguer une véritable usine d'un revendeur avant tout transfert de fonds. Cette checklist est celle que nous appliquons à chaque nouveau fournisseur, dans l'ordre qui permet de détecter le plus de fraudes le plus vite.</p>

<h2>La checklist en 12 points en un coup d'œil</h2>
<p><strong>Réponse courte :</strong> Douze vérifications et environ 90 minutes de travail permettent de distinguer une vraie usine d'un revendeur avant tout transfert d'argent. L'ordre : licence commerciale et code de crédit social unifié, puis capacité de production, et enfin conditions de paiement. Chaque vérification a une condition de réussite vérifiable sur un document ou un registre public.</p>

<p>Effectuez les vérifications dans cet ordre : l'identité juridique d'abord, la capacité ensuite, l'argent en dernier. Chaque ligne ci-dessous comporte une condition de validation que vous pouvez vérifier à partir d'un document ou d'un registre public, et non d'une conversation.</p>
<table>
<thead><tr><th>#</th><th>Vérification</th><th>Où vérifier</th><th>Condition de validation</th></tr></thead>
<tbody>
<tr><td>1</td><td>Licence d'entreprise et code de crédit</td><td>营业执照 + gsxt.gov.cn</td><td>Code reconnu, entité active, aucune inscription anormale</td></tr>
<tr><td>2</td><td>Champ d'activité</td><td>营业执照 经营范围</td><td>Mentionne la production, la fabrication ou la transformation</td></tr>
<tr><td>3</td><td>Adresse enregistrée vs adresse de l'usine</td><td>Licence + vidéo + documents d'exportation</td><td>Même district, écart explicable</td></tr>
<tr><td>4</td><td>Ancienneté de l'entreprise et contentieux</td><td>企查查 / 天眼查 / 中国裁判文书网</td><td>Aucun jugement récent pour non-livraison</td></tr>
<tr><td>5</td><td>Capital libéré et effectif</td><td>Registre + 社保人数</td><td>Effectif cohérent avec la production annoncée</td></tr>
<tr><td>6</td><td>Droits d'exportation</td><td>海关进出口货物收发货人备案</td><td>Code douanier à 10 chiffres délivré</td></tr>
<tr><td>7</td><td>Usine ou société de négoce</td><td>Les cinq tests décisifs ci-dessous</td><td>Au moins quatre tests sur cinq confirment la production</td></tr>
<tr><td>8</td><td>Certificats et rapports d'essai</td><td>Organisme émetteur / NANDO / IAF CertSearch</td><td>Numéro de certificat valide, périmètre conforme</td></tr>
<tr><td>9</td><td>Audit vidéo en direct</td><td>Appel en direct, prise de vue continue en déplacement</td><td>Cinq plans fixes réalisés sans coupure</td></tr>
<tr><td>10</td><td>Échantillon et échantillon de référence</td><td>Échantillon scellé conservé par les deux parties</td><td>Signé, photographié, référencé dans le PO</td></tr>
<tr><td>11</td><td>Identité du compte de paiement</td><td>Bloc bancaire du PI vs licence</td><td>Nom du compte identique à la dénomination sociale</td></tr>
<tr><td>12</td><td>Contrat et juridiction compétente</td><td>Texte du contrat</td><td>Organisme d'arbitrage ou tribunal désigné, recours défini</td></tr>
</tbody>
</table>

<h2>Points 1 à 3 : l'entité juridique</h2>
<p>La licence d'entreprise ne répond qu'à une seule question — l'existence d'une personne morale — mais elle y répond de manière définitive, et trois champs suffisent à écarter la plupart des revendeurs.</p>
<p><strong>Le code unifié de crédit social (统一社会信用代码) à 18 caractères</strong> est structuré, et non aléatoire : un caractère pour l'autorité d'enregistrement, un pour le type d'entité, six pour la division administrative, neuf pour l'identifiant de l'entité et un pour la somme de contrôle. Recherchez le code dans le registre national du crédit, puis comparez le nom renvoyé avec celui figurant sur la facture proforma, caractère par caractère. Une discordance entre le nom de la licence et celui de la facture constitue l'alerte précoce la plus fréquente d'un revendeur opérant sous l'identité d'un autre.</p>
<p><strong>Le champ d'activité (经营范围)</strong> est l'endroit où les sociétés de négoce se trahissent. Une entité manufacturière mentionne une activité de production, de fabrication ou de transformation — 生产, 制造, 加工. Une entité dont le champ d'activité ne mentionne que 销售 (vente), 批发 (vente en gros), 进出口 (import/export) ou 技术服务 (services techniques) ne fabrique rien, quoi qu'en dise son site web.</p>
<p><strong>L'adresse enregistrée</strong> doit se situer dans le même district industriel que l'usine revendiquée. Les écarts sont normaux — un bureau commercial au centre-ville, une usine dans un parc industriel de banlieue — mais une adresse de licence correspondant à un immeuble résidentiel ou à une tour de bureaux avec services, sans champ d'activité de production, signifie que vous avez affaire à un négociant.</p>

<h2>Points 4 et 5 : ancienneté de l'entreprise, contentieux et effectif réel</h2>
<p>Une entreprise enregistrée il y a huit mois peut tout à fait être un bon fournisseur, mais elle ne peut pas justifier de cinq ans d'historique, et toute prétention en ce sens est un mensonge que vous pouvez déceler en deux minutes.</p>
<p>Sur 企查查 ou 天眼查, vérifiez quatre éléments : la date d'enregistrement, la présence éventuelle de l'entreprise au 经营异常名录 (liste des anomalies d'exploitation), sa présence éventuelle sur la 严重违法失信名单 (liste des infractions graves) et l'existence de jugements pour non-livraison ou litiges de qualité dans 中国裁判文书网. Vérifiez ensuite le statut de 失信被执行人 (débiteurs condamnés) sur zxgk.court.gov.cn — un fournisseur qui a déjà refusé d'exécuter un jugement ne respectera pas davantage un engagement commercial.</p>
<p><strong>L'effectif est le signal le plus discret.</strong> Le 社保人数 (nombre de salariés couverts par l'assurance sociale) affiché dans les registres commerciaux constitue un indicateur approximatif du personnel réel. Une usine qui revendique 300 ouvriers avec 12 salariés assurés recourt soit massivement à de la main-d'œuvre intérimaire, soit ne fait pas tourner les lignes qu'elle prétend exploiter. Ni l'un ni l'autre n'est rédhibitoire en soi, mais les deux exigent une explication avant de passer une grosse commande.</p>
<p><strong>Le capital social</strong> est souscrit (认缴), et non libéré. Depuis juillet 2024, les sociétés à responsabilité limitée nouvellement enregistrées en Chine doivent libérer leur capital social dans un délai de cinq ans ; un montant très élevé sans preuve de libération ne signifie donc pas grand-chose. Demandez le montant libéré et le relevé bancaire si la taille de la commande le justifie.</p>

<h2>Point 6 : droits d'exportation et code douanier</h2>
<p>Une usine dépourvue de droits d'exportation ne peut pas établir de déclaration en douane en son propre nom, ce qui signifie que votre expédition sera déclarée sous le nom d'une société de négoce ou d'un agent. C'est légal et courant, mais cela change l'identité figurant sur les documents d'exportation — et cela compte lorsqu'un certificat, une demande de remboursement ou un litige dépend de l'expéditeur enregistré.</p>
<p>Demandez le code d'enregistrement douanier à 10 chiffres (海关注册编码) au titre du 进出口货物收发货人备案. Vous pourrez ensuite vérifier le niveau de crédit douanier de l'entité. Le statut AEO Advanced Certified Enterprise (高级认证企业) est un signal significatif : il signifie que la douane a audité le contrôle interne et la tenue des registres de l'entreprise. Son absence n'est pas un signal d'alarme ; une affirmation de ce statut qui ne peut être vérifiée en est un.</p>
<h2>Point 7 : usine ou société de négoce — cinq tests décisifs</h2>
<p>Cinq questions suffisent à distinguer une usine d'un revendeur doté d'une belle photothèque. Les sociétés de négoce ne sont pas mauvaises par nature — beaucoup apportent une réelle valeur ajoutée sur la consolidation et le contrôle qualité — mais vous devez savoir à qui vous payez, et avec quelle marge.</p>
<table>
<thead><tr><th>Test</th><th>Question à poser</th><th>Réponse d'une usine</th><th>Réponse d'un négociant</th></tr></thead>
<tbody>
<tr><td>Propriété des machines</td><td>« Envoyez la photo de la plaque signalétique de la machine qui fabrique ma pièce »</td><td>Modèle, tonnage, numéro de série, année d'achat</td><td>Image du catalogue fournisseur, ou une machine à laquelle ils ne peuvent pas se rendre à pied</td></tr>
<tr><td>Profondeur du process</td><td>« Quelles étapes réalisez-vous en interne et lesquelles sont sous-traitées ? »</td><td>Cite les étapes et les sous-traitants</td><td>Réponse vague : « on fait tout »</td></tr>
<tr><td>Données de non-conformité</td><td>« Quel est votre taux de défauts mensuel sur cette ligne ? »</td><td>Un chiffre, avec une tendance et une cause</td><td>Aucun chiffre, ou un chiffre parfait</td></tr>
<tr><td>Noms des opérateurs</td><td>Lors d'un appel en direct : « qui valide la première pièce ? »</td><td>Une personne nommée apparaît à l'écran</td><td>Esquive, ou la caméra ne bouge jamais</td></tr>
<tr><td>Cohérence des adresses</td><td>Comparez la licence, la vidéo et les documents d'exportation</td><td>Même adresse industrielle</td><td>Adresse de bureau, usine « ailleurs »</td></tr>
</tbody>
</table>
<p>Pour une version de cette comparaison adaptée aux stands de salons professionnels, voir <a href="/blog/how-to-verify-canton-fair-booth-real-factory-vs-trading-company">vérifier un stand de la Foire de Canton</a>.</p>

<h2>Point 8 : certificats et rapports d'essai</h2>
<p>Un certificat n'est qu'une allégation tant que son numéro ne se vérifie pas sur le système de l'organisme émetteur. Quatre types de documents comptent particulièrement, et chacun se vérifie à un endroit précis.</p>
<table>
<thead><tr><th>Document</th><th>Qui le délivre</th><th>Comment le vérifier</th><th>Ce qui échoue le plus souvent</th></tr></thead>
<tbody>
<tr><td>ISO 9001</td><td>Organisme de certification accrédité</td><td>Numéro du certificat sur le site de l'organisme ou dans IAF CertSearch</td><td>Le périmètre ou l'adresse du site ne correspond pas à l'usine</td></tr>
<tr><td>Marquage CE</td><td>Déclaration de conformité du fabricant ; organisme notifié lorsque la directive l'exige</td><td>DoC au dossier, numéro NB vérifié dans la base NANDO</td><td>La directive exige un NB, mais aucun numéro NB n'existe</td></tr>
<tr><td>Rapport d'essai RoHS</td><td>Laboratoire accrédité CNAS ou CMA</td><td>Numéro de rapport, photos des échantillons, liste des modèles</td><td>Le rapport porte sur un modèle différent de celui devisé</td></tr>
<tr><td>Enregistrement FDA</td><td>FDA américaine (établissement alimentaire, établissement de dispositifs médicaux, établissement cosmétique)</td><td>Numéro d'enregistrement dans le système FDA</td><td>Enregistrement expiré, ou portant sur une autre gamme de produits</td></tr>
</tbody>
</table>
<p>Deux réflexes suffisent à couper court à la plupart des fraudes documentaires : demandez le rapport, pas le logo, et vérifiez que le modèle, l'adresse de l'usine et la date d'essai correspondent au produit que vous achetez. Un rapport de 2019 portant sur un modèle similaire ne prouve rien sur la matière d'aujourd'hui.</p>

<h2>Point 9 : le script d'audit vidéo en direct</h2>
<p>Un appel vidéo en direct et sans coupure vaut mieux que n'importe quelle série de photos, car l'opérateur ne peut pas retoucher le temps. Demandez cinq plans fixes au cours d'une même session ininterrompue, et horodatez l'appel.</p>
<ul>
<li><strong>Plan 1 — la licence au mur ou en main.</strong> Demandez-leur de tenir la licence originale à côté de l'enseigne à l'entrée du site. La raison sociale et l'adresse doivent correspondre au résultat du registre.</li>
<li><strong>Plan 2 — la machine qui fabriquera votre pièce.</strong> Plaque signalétique avec modèle et tonnage, puis un trajet continu de la machine jusqu'au rack de matières, afin que les deux soient visiblement dans le même bâtiment.</li>
<li><strong>Plan 3 — la ligne en fonctionnement.</strong> Demandez la production en sortie de ligne et comptez les cartons visibles à l'image. La cadence horaire est un fait de capacité qui ne se met pas en scène sur une photo de banque d'images.</li>
<li><strong>Plan 4 — entrepôt et zone de conditionnement.</strong> Cherchez des cartons portant les marques d'expédition d'autres acheteurs — preuve d'une activité export en cours — ainsi que le standard d'emballage qui vous a été proposé.</li>
<li><strong>Plan 5 — le poste de contrôle qualité.</strong> Demandez qui réalise l'inspection, si un plan AQL est utilisé, et faites-vous montrer le dernier enregistrement d'inspection avec les colonnes de défauts renseignées.</li>
</ul>
<p>Un refus de se déplacer en continu, ou un appel qui « perd le signal » à répétition précisément quand vous demandez la halle machines, est en soi la réponse à la question.</p>

<h2>Point 10 : échantillons et protocole de l'échantillon de référence</h2>
<p>Un échantillon validé oralement n'est pas un standard : c'est un souvenir. L'échantillon de référence transforme votre validation en une référence opposable, détenue par les deux parties.</p>
<ul>
<li>Validez par écrit, avec des photos sous quatre angles, les dimensions clés et leurs tolérances, une référence de couleur et le poids.</li>
<li>Faites produire deux échantillons identiques : l'un reste scellé à l'usine, l'autre est scellé et expédié chez vous. Les deux sont signés et datés par une personne nommée.</li>
<li>Photographiez les deux échantillons à côté d'une règle et de l'étiquette signée, et joignez les photos au bon de commande.</li>
<li>Inscrivez cette phrase dans le bon de commande : « La production doit être conforme à l'échantillon de référence scellé daté AAAA-MM-JJ, ID échantillon XXX. »</li>
</ul>
<p>En cas de litige, la discussion passe de l'opinion à la comparaison en une minute. Pour les mécanismes de commande d'échantillons — coûts, délais et nombre de cycles à prévoir — voir <a href="/blog/sample-request">des demandes d'échantillons qui obtiennent une réponse rapide</a>.</p>

<h2>Point 11 : identité du compte de paiement</h2>
<p>Le nom du compte doit être identique à la raison sociale figurant sur la licence et sur la facture. Pas un nom similaire, pas une société du groupe, pas un compte de collecte à Hong Kong introduit en cours de route : la même chaîne de caractères.</p>
<ul>
<li>Confirmez les coordonnées bancaires par un second canal (un appel à un numéro que vous avez obtenu indépendamment, et non celui de la conversation).</li>
<li>Demandez une lettre de la banque ou une capture d'écran de la page du compte société affichant le nom du compte ; les fraudeurs comptent sur le fait que vous ne vérifierez jamais.</li>
<li>Considérez tout changement de compte bancaire en cours de commande comme un arrêt immédiat, jusqu'à vérification téléphonique auprès d'une personne connue. La fraude au détournement de paiement est le schéma le plus coûteux dans les signalements d'acheteurs que nous collectons.</li>
<li>Lorsque la valeur de la commande le justifie, utilisez une lettre de crédit : les documents doivent concorder, ce qui contraint l'expéditeur, le bénéficiaire et la facture à s'accorder.</li>
</ul>
<h2>Point 12 : contrat et juridiction compétente</h2>
<p>Le contrat détermine ce qui se passe lorsque l'inspection échoue, et devant quelle juridiction vous devrez faire valoir vos droits. Quatre éléments doivent figurer dans toute première commande, aussi petite soit-elle.</p>
<ul>
<li><strong>Identification des parties :</strong> raison sociale complète, code de crédit et adresse de l'entité vendeuse.</li>
<li><strong>Qualité par référence :</strong> la norme d'inspection, le niveau AQL et l'identifiant de l'échantillon de référence.</li>
<li><strong>Recours et délais :</strong> reprise, remplacement ou avoir, avec le nombre de jours accordés pour chaque réponse.</li>
<li><strong>Juridiction :</strong> un organisme d'arbitrage (CIETAC, HKIAC, SIAC) ou un tribunal désigné, ainsi que le droit applicable.</li>
</ul>
<p>Les pénalités de retard de livraison se négocient généralement sous la forme d'un faible pourcentage de la valeur de la commande par semaine, plafonné à un pourcentage à un chiffre de la commande. Quel que soit le montant, elles ne comptent que si le contrat précise aussi comment les réclamer.</p>

<h2>Signaux d'alerte annonçant une non-livraison</h2>
<p>Dans les 2 546 messages d'acheteurs que nous avons analysés, les mêmes signaux apparaissent avant presque chaque perte. Aucun ne constitue une preuve à lui seul ; trois réunis forment un schéma récurrent.</p>
<ul>
<li>Un compte bancaire ouvert au nom d'une personne physique, ou un changement tardif des coordonnées bancaires.</li>
<li>Un prix inférieur de 30–40% au marché, sans explication sur ce qui a été retiré.</li>
<li>Un refus d'inspection par un tiers, ou un « nous vous enverrons des photos à la place ».</li>
<li>Une société de moins de douze mois qui revendique un historique d'exportation de plusieurs années.</li>
<li>Un contact uniquement via une seule application de messagerie, pas de domaine de messagerie d'entreprise, pas de PI signée.</li>
<li>Une pression pour payer l'intégralité avant validation de l'échantillon, avec un délai exprimé en heures.</li>
</ul>

<h2>Si vous avez déjà payé : les 72 premières heures</h2>
<p>La rapidité détermine les chances de récupération. Les 72 premières heures servent à constituer les preuves et à geler les fonds, pas à négocier.</p>
<ol>
<li><strong>Constituez le dossier de preuves :</strong> contrat, facture pro forma, facture commerciale, confirmation SWIFT (MT103) indiquant le nom du compte bénéficiaire, historiques de discussion, rapport d'inspection et photos.</li>
<li><strong>Appelez votre banque</strong> pour savoir si un rappel ou une modification est encore possible ; pour un T/T récent, la fenêtre est courte.</li>
<li><strong>Déposez une plainte</strong> via le système de plainte des consommateurs 12315 et auprès du 市场监督管理局 de l'adresse de siège du fournisseur, en joignant le numéro de licence.</li>
<li><strong>Signalez les faits à la police</strong> (公安) s'il existe des preuves d'une intention de frauder plutôt que d'un litige commercial — la distinction est documentée dans le dossier de preuves.</li>
<li><strong>Engagez en parallèle la voie contractuelle :</strong> mise en demeure pour manquement au contrat, puis arbitrage ou contentieux devant la juridiction désignée.</li>
</ol>
<p>Ce qui ne fonctionne pas : menacer dans la messagerie, payer des « frais de récupération » supplémentaires à un tiers qui promet de récupérer l'argent, ou attendre que le fournisseur propose spontanément un remboursement.</p>

<h2>Questions fréquentes des acheteurs sur la vérification</h2>

<h3>Combien de temps prend la vérification complète en 12 points ?</h3>
<p>Environ quatre-vingt-dix minutes de travail sur documents, plus un appel vidéo en direct. Chaque consultation de registre prend quelques minutes, la comparaison de la licence et du périmètre d'activité prend quinze minutes, et l'audit vidéo prend trente à quarante-cinq minutes, visite des locaux comprise.</p>

<h3>Une société de négoce peut-elle être un fournisseur légitime ?</h3>
<p>Oui. Les négociants regroupent souvent plusieurs usines, gèrent les formalités d'exportation et assument un travail de coordination qu'une usine n'acceptera pas. L'exigence est la transparence : savoir que vous achetez via un négociant, connaître sa marge, et vérifier l'usine qui se trouve derrière pour tout ce qui touche à la qualité ou à la propriété intellectuelle.</p>

<h3>Que faire si le fournisseur refuse un appel vidéo ?</h3>
<p>Considérez-le comme une vérification échouée. Un fournisseur qui dispose d'une véritable usine peut la filmer avec un téléphone. Un refus, ou un appel qui perd sans cesse le signal autour de l'atelier, est une information — souvent la plus utile que vous obtiendrez avant de payer.</p>

<h3>Une licence d'exploitation chinoise prouve-t-elle la propriété de l'usine ?</h3>
<p>Non. La licence prouve l'existence d'une personne morale ; le périmètre d'activité prouve si elle est autorisée à fabriquer ; l'adresse et la vidéo prouvent où elle exerce. Seule la combinaison de ces éléments vous dit si l'entité qui vous facturera est bien celle qui fabriquera les marchandises.</p>

<h3>Comment vérifier un certificat ISO 9001 ?</h3>
<p>Relevez le numéro du certificat, le nom de l'organisme certificateur et le périmètre, puis vérifiez le numéro sur le site de l'organisme certificateur lui-même ou sur IAF CertSearch. Un certificat valide dont le périmètre exclut votre catégorie de produits, ou dont l'adresse de site correspond à une autre usine, ne certifie pas votre commande.</p>

<h3>Faut-il un audit d'usine ou un appel vidéo suffit-il ?</h3>
<p>Un appel vidéo vérifie l'identité et la capacité à faible coût, ce qui suffit pour une première commande de faible volume. Un audit sur site formel apporte des données de capacité, des documents de conformité sociale et une analyse approfondie des processus ; il se justifie lorsque le montant annuel des achats ou le risque produit justifie une journée du temps d'un tiers. Voir <a href="/blog/capacity-audit">l'audit de la capacité de l'usine</a>.</p>

<h3>Quel est le document le plus utile à demander ?</h3>
<p>La facture pro forma avec le bloc bancaire. Elle réunit sur un seul document le nom de l'entité, la spécification du produit, l'incoterm, l'échéancier de paiement et le compte de réception — précisément l'ensemble des informations que les fraudeurs ont besoin que vous ne recoupiez pas.</p>

<h3>Quel montant doit représenter une première commande ?</h3>
<p>Assez faible pour qu'une perte totale ne mette pas l'entreprise en difficulté. De nombreux acheteurs commencent par un lot d'essai équivalent à un carton ou une palette, vérifient la qualité et la communication, puis montent en volume. Une première commande plus petite est presque toujours moins coûteuse qu'un litige de grande ampleur.</p>

<h2>Étape suivante</h2>
<p>Envoyez-nous la licence d'exploitation ou le code de crédit du fournisseur ainsi que la spécification du produit. Nous appliquons cette liste de contrôle et vous remettons un verdict d'une page — statut de l'entité, correspondance du périmètre d'activité, vérification des certificats, conclusions de l'audit vidéo et recommandation de paiement — avant tout transfert de fonds. <a href="/contact">Demander une vérification de fournisseur</a>.</p>
HTML,
];

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProfilVisa;
use App\Models\StatutsEtat;
use App\Models\InformationsPersonnelles;
use App\Models\CoordonneesPersonnelles;
use App\Models\PiecesIdentites;
use App\Models\SituationProfessionnelle;
use App\Models\QuestionnairesDocuments;
use App\Models\InformationsParents;
use App\Models\InformationsMineurs;
use App\Models\AddMessageProfilVisa;
use App\Models\Entreprises;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Pagination\LengthAwarePaginator;
use DataTables;

class ProfilVisaController extends Controller
{
    /**
     * ✅ MIDDLEWARE CORRIGÉ - Sécurité renforcée
     */
    public function __construct()
    {
        $this->middleware(['auth']);
        
        // Middleware pour l'accès au module
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            
            if (!$user) {
                return redirect()->route('login')->with('error', 'Connexion requise');
            }
            
            return $next($request);
        });
        
        // Middleware pour suppression multiple - ADMIN UNIQUEMENT
        $this->middleware(function ($request, $next) {
            $action = $request->route()->getActionMethod();
            
            if (in_array($action, ['massDelete'])) {
                $user = auth()->user();
                
                if (!$this->canMassDeleteProfils($user)) {
                    Log::warning("TENTATIVE SUPPRESSION MULTIPLE NON AUTORISÉE par {$user->name}");
                    
                    if ($request->expectsJson()) {
                        return response()->json([
                            'success' => false,
                            'error' => 'ACCÈS REFUSÉ: Seuls les Administrateurs peuvent effectuer des suppressions multiples.'
                        ], 403);
                    }
                    
                    return redirect()->back()->with('error', 'ACCÈS REFUSÉ: Seuls les Administrateurs peuvent effectuer des suppressions multiples.');
                }
            }
            
            return $next($request);
        })->only(['massDelete']);
    }

    /**
     * ✅ MÉTHODE INDEX CORRIGÉE - Affichage sécurisé avec filtrage par utilisateur
     */
    public function index(Request $request): mixed
    {
        try {
            $linkEditor = "https://ed.psiafrica.ci";
            $link_ext = "https://psiafrica.ci";
            $user1d = Auth::user()->id;
            $user = Auth::user();
            $dataEntreprise = Entreprises::where('user1d', $user1d)->first();
            $ent1d = 1;
            
            $dataStatutsEtat = StatutsEtat::where('etat', 1)->orderBy('libelle', 'asc')->get();
            $dataConseillerClients = DB::table('users')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->where('users.etat', '=', 1)
                ->where('model_has_roles.role_id', '=', 7)
                ->select('users.*', 'model_has_roles.role_id')
                ->get();

            // ✅ CORRECTION CRITIQUE : Filtrage sécurisé par type d'utilisateur
            $baseQuery = ProfilVisa::where('ent1d', 1);
            
            // ✅ SÉCURITÉ : Les utilisateurs publics ne voient QUE leurs propres profils
            if (!$this->isAgent($user)) {
                $baseQuery->where('user1d', $user->id);
                Log::info("Restriction appliquée: utilisateur public {$user->name} voit seulement ses profils");
            } else {
                Log::info("Accès agent: {$user->name} voit tous les profils");
            }

            // Gestion des filtres de recherche
            if(isset($request->btnSend) AND $request->btnSend != "") {
                if($request->btnSend == "search_by_date") {
                    if(isset($request->date_debut) AND $request->date_debut != "") {
                        $date_debut = $request->date_debut;
                    } else {
                        $date_debut = Carbon::now()->toDateString();
                    }
                    if(isset($request->date_fin) AND $request->date_fin != "") {
                        $date_fin = $request->date_fin;
                    } else {
                        $date_fin = Carbon::now()->toDateString();
                    }
                    $dataProfilVisa = (clone $baseQuery)->whereBetween('profil_visa.created_at', [$date_debut, $date_fin])->orderBy('id', 'desc')->paginate(100);
                }
                elseif($request->btnSend == "search_by_name") {
                    if(isset($request->id_user1d) AND $request->id_user1d != "") {
                        $id_user1d = $request->id_user1d;
                    } else {
                        $id_user1d = 0;
                    }
                    $dataProfilVisa = (clone $baseQuery)->where('profil_visa.user1d', $id_user1d)->orderBy('id', 'desc')->paginate(100);
                }
                elseif($request->btnSend == "search_by_id_profil_visa") {
                    if(isset($request->id_profil_visa) AND $request->id_profil_visa != "") {
                        $id_profil_visa = $request->id_profil_visa;
                    } else {
                        $id_profil_visa = 0;
                    }
                    $dataProfilVisa = (clone $baseQuery)->where('profil_visa.id', $id_profil_visa)->orderBy('id', 'desc')->paginate(100);
                }
                elseif($request->btnSend == "search_by_type_profil") {
                    if(isset($request->type_profil_visa) AND $request->type_profil_visa != "") {
                        $type_profil_visa = $request->type_profil_visa;
                    } else {
                        $type_profil_visa = 0;
                    }
                    $dataProfilVisa = (clone $baseQuery)->where('profil_visa.type_profil_visa', $type_profil_visa)->orderBy('id', 'desc')->paginate(100);
                }
                else {
                    $dataProfilVisa = (clone $baseQuery)->orderBy('id', 'desc')->paginate(100);
                }
            }
            else {
                $dataProfilVisa = (clone $baseQuery)->orderBy('id', 'desc')->paginate(100);
            }
            
            $dataAllProfilVisa = (clone $baseQuery)->orderBy('id', 'desc')->get();
            
            Log::info("Index Profil Visa chargé pour {$user->name} - {$dataProfilVisa->count()} profils affichés");
            
            return view('admin.profil-visa.profil-visa', compact('linkEditor', 'user1d', 'dataProfilVisa', 'dataEntreprise', 'ent1d', 'dataConseillerClients', 'dataStatutsEtat', 'link_ext', 'dataAllProfilVisa'));

        } catch (\Exception $e) {
            Log::error('Erreur index ProfilVisa: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement des profils visa: ' . $e->getMessage());
        }
    }

    /**
     * ✅ MÉTHODE PRINCIPALE CORRIGÉE - Basée sur l'ancien code fonctionnel
     * Ajouter un message à un profil visa
     */
    public function getAddMessageProfilVisa(Request $request)
    {
        try {
            Log::info('Tentative ajout message profil visa', [
                'user_id' => Auth::user()->id,
                'profil_id' => $request->id ?? 'non fourni',
                'objet' => $request->objet ?? 'non fourni'
            ]);

            // ✅ VALIDATION CORRIGÉE - Message n'est plus requis
            $validator = Validator::make($request->all(), [
                'objet' => 'required|string|max:255',
                'user1d' => 'required|integer',
                'id' => 'required|integer|exists:profil_visa,id',
            ], [
                'objet.required' => 'L\'objet du message est obligatoire',
                'user1d.required' => 'L\'utilisateur est requis',
                'id.required' => 'L\'ID du profil visa est requis',
                'id.exists' => 'Ce profil visa n\'existe pas'
            ]);

            if ($validator->fails()) {
                Log::warning('Validation échoué ajout message', [
                    'errors' => $validator->errors()->toArray(),
                    'user_id' => Auth::user()->id
                ]);
                return redirect()->back()->withInput()->with('error', $validator->messages()->first());
            }

            // ✅ VÉRIFICATION DE SÉCURITÉ : L'utilisateur peut-il modifier ce profil ?
            $user = Auth::user();
            $profilVisa = ProfilVisa::find($request->id);
            
            if (!$profilVisa) {
                return redirect()->back()->with('error', 'Profil visa non trouvé');
            }

            // Les utilisateurs publics ne peuvent modifier que leurs propres profils
            if (!$this->isAgent($user) && $profilVisa->user1d != $user->id) {
                Log::warning("Tentative modification non autorisée", [
                    'user_id' => $user->id,
                    'profil_owner' => $profilVisa->user1d,
                    'profil_id' => $request->id
                ]);
                return redirect()->back()->with('error', 'Vous ne pouvez modifier que vos propres profils');
            }

            // ✅ GESTION DU DOSSIER DE FICHIERS
            $directoryPathUser = public_path('upload/profil-visa/'.$request->id.'/'); 
            if (!File::isDirectory($directoryPathUser)) {
                File::makeDirectory($directoryPathUser, 0755, true, true);
                Log::info("Dossier créé: {$directoryPathUser}");
            }

            // ✅ GESTION DU FICHIER JOINT
            $photo = "NO";
            if ($request->hasFile('photo')) {
                try {
                    $this->validate($request, [
                        'photo' => 'required|mimes:jpeg,png,jpg,pdf,doc,docx,JPEG,PNG,JPG,PDF,DOC,DOCX|max:10000',
                    ], [
                        'photo.mimes' => 'Le fichier doit être de type: jpeg, png, jpg, pdf, doc, docx',
                        'photo.max' => 'Le fichier ne doit pas dépasser 10MB'
                    ]);

                    $image = $request->file('photo');
                    $extension = $image->getClientOriginalExtension();
                    $photo = time() . '_' . $request->id . '_fichier.' . $extension;
                    
                    $image->move($directoryPathUser, $photo);
                    Log::info("Fichier uploadé: {$photo}");
                    
                } catch (\Exception $e) {
                    Log::error('Erreur upload fichier: ' . $e->getMessage());
                    return redirect()->back()->withInput()->with('error', 'Erreur lors de l\'upload du fichier: ' . $e->getMessage());
                }
            }

            // ✅ GESTION DU MESSAGE OPTIONNEL - Nouvelle fonctionnalité
            $messageContent = $request->message;
            if (empty($messageContent) || trim($messageContent) === '') {
                $messageContent = "Message concernant: " . $request->objet;
                if ($photo !== "NO") {
                    $messageContent .= " - Voir fichier joint";
                }
            }

            // ✅ CRÉATION DU MESSAGE
            $AddMessageProfilVisa = new AddMessageProfilVisa;
            $AddMessageProfilVisa->message = $messageContent;
            $AddMessageProfilVisa->objet = $request->objet;
            $AddMessageProfilVisa->id_profil_visa = $request->id;
            $AddMessageProfilVisa->user1d = $request->user1d;
            $AddMessageProfilVisa->photo = $photo;
            $AddMessageProfilVisa->created_at = now();
            $AddMessageProfilVisa->updated_at = now();
            
            $success = $AddMessageProfilVisa->save();

            if ($success) {
                Log::info('Message ajouté avec succès', [
                    'message_id' => $AddMessageProfilVisa->id,
                    'profil_id' => $request->id,
                    'user_id' => $request->user1d,
                    'has_file' => ($photo !== "NO")
                ]);

                return redirect('profil-visa')->with('success', 'Message ajouté avec succès!');
            } else {
                Log::error('Échec sauvegarde message profil visa');
                return redirect('profil-visa')->with('error', 'Échec de création du message! Réessayez.');
            }

        } catch (\Exception $e) {
            Log::error('Erreur getAddMessageProfilVisa: ' . $e->getMessage(), [
                'user_id' => Auth::user()->id ?? 'non connecté',
                'profil_id' => $request->id ?? 'non fourni',
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect('profil-visa')->with('error', 'Une erreur s\'est produite: ' . $e->getMessage());
        }
    }

    /**
     * ✅ MÉTHODE ALTERNATIVE - Redirection vers la méthode principale
     */
    public function addMessage(Request $request)
    {
        return $this->getAddMessageProfilVisa($request);
    }

    /**
     * ✅ AJOUTER/MODIFIER STATUT PROFIL VISA
     */
    public function addStatutsEtat(Request $request)
    {
        try {
            $currentDateTime = Carbon::now()->format('Y-m-d H:i:s');
            
            $validator = Validator::make($request->all(), [
                'user1d' => 'required|integer',
                'id' => 'required|integer|exists:profil_visa,id',
                'id_statuts_etat' => 'required|integer|exists:statuts_etat,id',
            ], [
                'id_statuts_etat.required' => 'Le statut est obligatoire',
                'id_statuts_etat.exists' => 'Ce statut n\'existe pas'
            ]);
            
            if ($validator->fails()) {
                return redirect()->back()->withInput()->with('error', $validator->messages()->first());
            }

            // ✅ VÉRIFICATION DE SÉCURITÉ
            $user = Auth::user();
            $profilVisa = ProfilVisa::find($request->id);
            
            if (!$profilVisa) {
                return redirect()->back()->with('error', 'Profil visa non trouvé');
            }

            // Seuls les agents peuvent modifier les statuts
            if (!$this->isAgent($user)) {
                Log::warning("Tentative modification statut non autorisée par utilisateur public", [
                    'user_id' => $user->id,
                    'profil_id' => $request->id
                ]);
                return redirect()->back()->with('error', 'Seuls les agents peuvent modifier les statuts');
            }
            
            $payload = [
                'update_user' => $request->user1d,
                'id_statuts_etat' => $request->id_statuts_etat,
                'updated_at' => $currentDateTime,
            ];

            // Ajouter le message si fourni
            if ($request->filled('message')) {
                $payload['message'] = $request->message;
            }

            $update = $profilVisa->update($payload);

            if ($update) {
                Log::info('Statut mis à jour', [
                    'profil_id' => $request->id,
                    'nouveau_statut' => $request->id_statuts_etat,
                    'user_id' => $request->user1d
                ]);

                return redirect()->back()->with('success', 'Statut du profil visa mis à jour avec succès!');
            }

            return redirect()->back()->with('error', 'Échec de mise à jour du statut! Réessayez.');
            
        } catch (\Exception $e) {
            Log::error('Erreur addStatutsEtat: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur s\'est produite: ' . $e->getMessage());
        }
    }

    /**
     * ✅ FORMULAIRE DE CRÉATION (si nécessaire)
     */
    public function createForm()
    {
        try {
            $user = Auth::user();
            $dataStatutsEtat = StatutsEtat::where('etat', 1)->orderBy('libelle', 'asc')->get();
            
            return view('admin.profil-visa.create', compact('dataStatutsEtat'));
            
        } catch (\Exception $e) {
            Log::error('Erreur createForm: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement du formulaire');
        }
    }

    /**
     * ✅ VOIR DÉTAILS PROFIL VISA
     */
    public function view($id)
    {
        try {
            $user = Auth::user();
            $profilVisa = ProfilVisa::with(['statutEtat', 'messages'])->find($id);
            
            if (!$profilVisa) {
                return redirect()->back()->with('error', 'Profil visa non trouvé');
            }

            // Vérification d'accès
            if (!$this->isAgent($user) && $profilVisa->user1d != $user->id) {
                return redirect()->back()->with('error', 'Accès non autorisé');
            }

            return view('admin.profil-visa.view', compact('profilVisa'));
            
        } catch (\Exception $e) {
            Log::error('Erreur view profil visa: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement des détails');
        }
    }

    /**
     * ✅ FORMULAIRE D'ÉDITION
     */
    public function editForm($id)
    {
        try {
            $user = Auth::user();
            $profilVisa = ProfilVisa::find($id);
            
            if (!$profilVisa) {
                return redirect()->back()->with('error', 'Profil visa non trouvé');
            }

            // Vérification d'accès
            if (!$this->canEditProfil($user, $profilVisa)) {
                return redirect()->back()->with('error', 'Vous ne pouvez pas modifier ce profil');
            }

            $dataStatutsEtat = StatutsEtat::where('etat', 1)->orderBy('libelle', 'asc')->get();
            
            return view('admin.profil-visa.edit', compact('profilVisa', 'dataStatutsEtat'));
            
        } catch (\Exception $e) {
            Log::error('Erreur editForm: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement du formulaire d\'édition');
        }
    }

    /**
     * ✅ METTRE À JOUR PROFIL VISA
     */
    public function update(Request $request)
    {
        try {
            $currentDateTime = Carbon::now()->format('Y-m-d H:i:s');
            
            $validator = Validator::make($request->all(), [
                'user1d' => 'required|integer',
                'id' => 'required|integer|exists:profil_visa,id',
                'etat' => 'required|integer',
            ]);
            
            if ($validator->fails()) {
                return redirect()->back()->withInput()->with('error', $validator->messages()->first());
            }

            $user = Auth::user();
            $profilVisa = ProfilVisa::find($request->id);
            
            if (!$profilVisa) {
                return redirect()->back()->with('error', 'Profil visa non trouvé');
            }

            if (!$this->canEditProfil($user, $profilVisa)) {
                return redirect()->back()->with('error', 'Vous ne pouvez pas modifier ce profil');
            }
            
            $payload = [
                'update_user' => $request->user1d,
                'etat' => $request->etat,
                'updated_at' => $currentDateTime,
            ];

            $update = $profilVisa->update($payload);

            if ($update) {
                Log::info('Profil visa mis à jour', ['profil_id' => $request->id]);
                return redirect()->back()->with('success', 'Profil visa mis à jour avec succès!');
            }

            return redirect()->back()->with('error', 'Échec de mise à jour du profil visa! Réessayez.');
            
        } catch (\Exception $e) {
            Log::error('Erreur update: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur s\'est produite: ' . $e->getMessage());
        }
    }

    /**
     * ✅ CRÉER NOUVEAU PROFIL VISA
     */
    public function create(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'libelle' => 'required|string|max:255',
                'id_site' => 'required',
                'abreviation' => 'required|string|max:10',
                'user1d' => 'required|integer',
                'ent1d' => 'required|integer',
            ]);
            
            if ($validator->fails()) {
                return redirect()->back()->withInput()->with('error', $validator->messages()->first());
            }

            $ProfilVisa = new ProfilVisa;
            $ProfilVisa->libelle = $request->libelle;
            $ProfilVisa->id_site = $request->id_site;
            $ProfilVisa->abreviation = $request->abreviation;
            $ProfilVisa->contact = $request->contact;
            $ProfilVisa->description = $request->description;
            $ProfilVisa->user1d = $request->user1d;
            $ProfilVisa->ent1d = $request->ent1d;
            $ProfilVisa->save();
            
            if ($ProfilVisa) {
                Log::info('Nouveau profil visa créé', ['profil_id' => $ProfilVisa->id]);
                return redirect('profil-visa')->with('success', 'Profil visa créé avec succès!');
            } else {
                return redirect('profil-visa')->with('error', 'Échec de création du profil visa! Réessayez.');
            }
            
        } catch (\Exception $e) {
            Log::error('Erreur create: ' . $e->getMessage());
            return redirect('profil-visa')->with('error', 'Une erreur s\'est produite: ' . $e->getMessage());
        }
    }

    /**
     * ✅ SUPPRIMER PROFIL VISA (Sécurisé)
     */
    public function delete(Request $request): mixed
    {
        try {
            $user = Auth::user();
            
            if (!$this->canDeleteProfil($user)) {
                Log::warning("Tentative suppression non autorisée", ['user_id' => $user->id]);
                return redirect('profil-visa')->with('error', 'Vous n\'avez pas les droits pour supprimer des profils');
            }

            $profilVisa = ProfilVisa::find($request->id);
            
            if (!$profilVisa) {
                return redirect('profil-visa')->with('error', 'Profil visa non trouvé');
            }

            // Supprimer l'utilisateur associé si c'est un profil public
            $checkProfilVisa = ProfilVisa::where('id', $request->id)->first();
            if ($checkProfilVisa && $User = User::find($checkProfilVisa->user1d)) {
                $User->delete();
            }

            $profilVisa->delete();
            
            Log::info('Profil visa supprimé', [
                'profil_id' => $request->id,
                'deleted_by' => $user->id
            ]);

            return redirect('profil-visa')->with('success', 'Profil visa supprimé avec succès!');
            
        } catch (\Exception $e) {
            Log::error('Erreur delete: ' . $e->getMessage());
            return redirect('profil-visa')->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * ✅ STATISTIQUES PROFIL VISA
     */
    public function getStatistics()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['error' => 'Non connecté'], 401);
            }

            $baseQuery = ProfilVisa::where('ent1d', 1);
            
            // Filtrer pour les utilisateurs publics
            if (!$this->isAgent($user)) {
                $baseQuery->where('user1d', $user->id);
            }
            
            $stats = [
                'total_demandes' => (clone $baseQuery)->count(),
                'demandes_en_attente' => (clone $baseQuery)->whereNull('id_statuts_etat')->count(),
                'demandes_ce_mois' => (clone $baseQuery)
                    ->whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count(),
                'demandes_aujourd_hui' => (clone $baseQuery)
                    ->whereDate('created_at', Carbon::now()->toDateString())
                    ->count(),
            ];

            // Statistiques par statut (pour les agents)
            if ($this->isAgent($user)) {
                $statutsStats = [];
                $statuts = StatutsEtat::where('etat', 1)->get();
                
                foreach ($statuts as $statut) {
                    $statutsStats[$statut->libelle] = (clone $baseQuery)
                        ->where('id_statuts_etat', $statut->id)
                        ->count();
                }
                
                $stats['statuts'] = $statutsStats;
            }
            
            return response()->json([
                'success' => true,
                'statistics' => $stats,
                'user_info' => [
                    'name' => $user->name,
                    'type' => $user->type_user ?? 'public',
                    'is_agent' => $this->isAgent($user)
                ],
                'timestamp' => now()->toISOString()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur API statistiques: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    // ==================== MÉTHODES UTILITAIRES SÉCURISÉES ====================

    /**
     * ✅ Vérifier si l'utilisateur est un agent
     */
    private function isAgent($user): bool
    {
        try {
            $hasAgentRole = false;
            if (method_exists($user, 'hasAnyRole')) {
                $hasAgentRole = $user->hasAnyRole(['Admin', 'Super Admin', 'Agent Comptoir', 'Commercial']);
            }
                          
            $hasAgentType = in_array($user->type_user ?? 'public', ['admin', 'agent_comptoir', 'commercial']);
            
            return $hasAgentRole || $hasAgentType;
        } catch (\Exception $e) {
            return in_array($user->type_user ?? 'public', ['admin', 'agent_comptoir', 'commercial']);
        }
    }

    /**
     * ✅ Vérifier si l'utilisateur peut éditer un profil
     */
    private function canEditProfil($user, $profilVisa): bool
    {
        try {
            // Les agents peuvent modifier tous les profils
            if ($this->isAgent($user)) {
                return true;
            }
            
            // Les utilisateurs publics ne peuvent modifier que leurs propres profils
            return $profilVisa->user1d == $user->id;
            
        } catch (\Exception $e) {
            Log::error('Erreur canEditProfil: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * ✅ Vérifier si l'utilisateur peut supprimer des profils
     */
    private function canDeleteProfil($user): bool
    {
        try {
            if (method_exists($user, 'hasAnyRole')) {
                return $user->hasAnyRole(['Super Admin', 'Admin']);
            }
            
            return $user->type_user === 'admin';
            
        } catch (\Exception $e) {
            return $user->type_user === 'admin';
        }
    }

    /**
     * ✅ Vérifier si l'utilisateur peut effectuer des suppressions multiples
     */
    private function canMassDeleteProfils($user): bool
    {
        try {
            $hasAdminRole = false;
            $hasAdminType = false;
            $hasDeletePermission = false;
            
            if (method_exists($user, 'hasRole')) {
                $hasAdminRole = $user->hasRole(['Super Admin', 'Admin']);
            }
            
            $hasAdminType = ($user->type_user === 'admin');
            
            if (method_exists($user, 'can')) {
                $hasDeletePermission = $user->can('delete_profil_visa');
            }
            
            return ($hasAdminRole || $hasAdminType) && $hasDeletePermission;
            
        } catch (\Exception $e) {
            Log::error('Erreur canMassDeleteProfils: ' . $e->getMessage());
            return false;
        }
    }
}
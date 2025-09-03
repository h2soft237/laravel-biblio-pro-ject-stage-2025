<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\OverdueBookReminder;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Exception;

class SendOverdueReminders extends Command
{
    /**
     * Le nom et la signature de la commande console.
     *
     * @var string
     */
    protected $signature = 'reminders:send-overdue';

    /**
     * La description de la commande console.
     *
     * @var string
     */
    protected $description = 'Envoie des e-mails de rappel pour les livres en retard et pénalise les membres concernés.';

    /**
     * Exécute la commande console.
     */
    public function handle()
    {
        try {
            // On récupère tous les emprunts qui n'ont pas encore été retournés
            // et dont la date de retour prévue est passée.
            $overdueBorrowings = Borrowing::with('book', 'member')
                ->whereNull('returned_at')
                ->where('due_date', '<', now())
                ->get();

            // On regroupe les emprunts par utilisateur pour n'envoyer qu'un seul e-mail par personne.
            $groupedByUser = $overdueBorrowings->groupBy('member_id');

            foreach ($groupedByUser as $userId => $borrowings) {
                try {
                    $user = $borrowings->first()->member->user;

                    // Vérifier si l'utilisateur existe
                    if (!$user) {
                        $this->error("Membre avec l'ID {$userId} non trouvé. L'envoi du rappel a été ignoré.");
                        continue;
                    }

                    // Appliquer une pénalité si l'utilisateur n'est pas déjà pénalisé.
                    if (!$user->is_penalized) {
                        $user->is_penalized = true;
                        $user->penalized_until = Carbon::now()->addWeek();
                        $user->save();
                        $this->info("Le membre {$user->email} a été pénalisé pour un retard de livre.");
                    }

                    // Envoyer l'e-mail de rappel.
                    Mail::to($user->email)->send(new OverdueBookReminder($user, $borrowings));
                    $this->info("E-mail de rappel envoyé à {$user->email} pour {$borrowings->count()} livre(s) en retard.");
                } catch (Exception $e) {
                    $this->error("Une erreur s'est produite lors du traitement du membre avec l'ID {$userId}: " . $e->getMessage());
                    continue;
                }
            }
            $this->info('Envoi des rappels et application des pénalités terminés.');
        } catch (Exception $e) {
            $this->error("Une erreur générale s'est produite lors de l'exécution de la commande: " . $e->getMessage());
        }
    }

}

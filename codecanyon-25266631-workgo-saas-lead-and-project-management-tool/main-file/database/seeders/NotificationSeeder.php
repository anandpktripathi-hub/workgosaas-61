<?php

namespace Database\Seeders;

use App\Models\NotificationTemplateLangs;
use App\Models\NotificationTemplates;
Use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $notifications = [
            'lead_create' => 'New Lead',
            'new_estimation' => 'New Estimation',
            'new_invoice' => 'New Invoice',
            'invoice_status_update' => 'Invoice Status Update',
            'new_project' => 'New Project',
            'new_milestone' => 'New Milestone',
            'milestone_status_update' => 'Milestone Status Update',
            'new_task' => 'New Task',
            'task_move' => 'Task Moved',
            'task_comment' => 'New Task Comment',
            'invoice_payment' => 'Invoice Payment'
        ];
        $types = [
            'slack',
            'telegram',
        ];

        $defaultTemplate = [
        'slack' => [

            'lead_create' => [
                'variables' => '{
                    "Employee": "name",
                    "Employee Email": "employee_email",
                    "Lead Name": "lead_name",
                    "URL": "url",
                    "Company Name": "lead_company_name",
                    "App Name": "app_name",
                    "App Url": "app_url"
                    }',
                'lang' => [
                    'ar' => 'عميل محتمل جديد تم إنشاؤه بواسطة {lead_company_name}.',
                    'da' => 'Nyt kundeemne  oprettet af {lead_company_name}.',
                    'de' => 'Neuer Lead  erstellt von {lead_company_name}.',
                    'en' => 'New Lead  created by {lead_company_name}.',
                    'es' => 'Nueva Lead  creada por {lead_company_name}.',
                    'fr' => 'Nouveau prospect  créé par {lead_company_name}.',
                    'it' => 'Nuovo lead  creato da {lead_company_name}.',
                    'ja' => '{lead_company_name} によって作成された新しいリード .',
                    'nl' => 'Nieuwe lead  gemaakt door {lead_company_name}.',
                    'pl' => 'Nowy potencjalny klient  utworzony przez {lead_company_name}.',
                    'ru' => 'Новый интерес  создан {lead_company_name}.',
                    'tr' => '{lead_company_name} tarafından oluşturulan yeni Potansiyel Müşteri.',
                    'zh' => '由 {lead_company_name} 创建的新潜在客户.',
                    'he' => 'ליד חדש נוצר על ידי {lead_company_name}.',
                    'pt' => 'Novo Lead criado por {lead_company_name}.',
                ],
            ],

            'new_estimation' => [
                'variables' => '{
                    "Estimation Id" : "estimation_name",
                    "Estimation Client" : "estimation_client",
                    "Company Name" : "company_name",
                    "Estimation Status" : "estimation_status",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',
                'lang' => [
                    'ar' => 'تم إنشاء تقدير جديد بواسطة {employee_name}.',
                    'da' => 'Nyt estimat oprettet af {employee_name}.',
                    'de' => 'Neue Schätzung erstellt von {employee_name}.',
                    'en' => 'New Estimation Created by {employee_name}.',
                    'es' => 'Nueva estimación creada por {employee_name}.',
                    'fr' => 'Nouvelle estimation créée par {employee_name}.',
                    'it' => 'Nuova stima creata da {employee_name}.',
                    'ja' => '{employee_name} によって新しい見積もりが作成されました。',
                    'nl' => 'Nieuwe schatting gemaakt door {employee_name}.',
                    'pl' => 'Nowe oszacowanie utworzone przez {employee_name}.',
                    'ru' => 'Новая оценка создана {employee_name}.',
                    'tr' => '{employee_name} tarafından oluşturulan Yeni Tahmin.',
                    'zh' => '由 {employee_name} 创建的新估算.',
                    'he' => 'הערכה חדשה נוצרה על ידי {employee_name}.',
                    'pt' => 'Nova estimativa criada por {employee_name}.',
                ],
            ],

            'new_invoice' => [
                'variables' => '{
                    "Invoice Id" : "invoice_id",
                    "Client Name" : "client_name",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'فاتورة جديدة {invoice_id} أنشأها {employee_name}.',
                    'da' => 'Ny faktura {invoice_id} oprettet af {employee_name}.',
                    'de' => 'Neue Rechnung {invoice_id} erstellt von {employee_name}.',
                    'en' => 'New invoice {invoice_id} created by {employee_name}.',
                    'es' => 'Nueva factura {invoice_id} creada por {employee_name}.',
                    'fr' => 'Nouvelle facture {invoice_id} créée par {employee_name}.',
                    'it' => 'Nuova fattura {invoice_id} creata da {employee_name}.',
                    'ja' => '{employee_name} によって作成された新しい請求書 {invoice_id}。',
                    'nl' => 'Nieuwe factuur {invoice_id} gemaakt door {employee_name}.',
                    'pl' => 'Nowa faktura {invoice_id} utworzona przez {employee_name}.',
                    'ru' => 'Новый счет {invoice_id} создан {employee_name}.',
                    'tr' => '{employee_name} tarafından oluşturulan yeni fatura {invoice_id}.',
                    'zh' => '由 {employee_name} 创建的新发票 {invoice_id}.',
                    'he' => 'חשבונית חדשה {invoice_id} נוצרה על ידי {employee_name}.',
                    'pt' => 'Nova fatura {invoice_id} criada por {employee_name}.',
                ],
            ],

            'invoice_status_update' => [
                'variables' => '{
                    "Invoice Id" : "invoice_id",
                    "Client Name" : "client_name",
                    "Company Name" : "company_name",
                    "Invoice Old Status" : "invoice_old_status",
                    "Invoice New Status" : "invoice_new_status",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم تحديث حالة الفاتورة بواسطة {employee_name}.',
                    'da' => 'Fakturastatus opdateret af {employee_name}.',
                    'de' => 'Rechnungsstatus aktualisiert von {employee_name}.',
                    'en' => 'Invoice status updated by {employee_name}.',
                    'es' => 'Estado de la factura actualizado por {employee_name}.',
                    'fr' => 'État de la facture mis à jour par {employee_name}.',
                    'it' => 'Stato della fattura aggiornato da {employee_name}.',
                    'ja' => '請求書のステータスは {employee_name} によって更新されました。',
                    'nl' => 'Factuurstatus bijgewerkt door {employee_name}.',
                    'pl' => 'Status faktury został zaktualizowany przez {employee_name}.',
                    'ru' => 'Статус счета обновлен пользователем {employee_name}.',
                    'tr' => 'Fatura durumu {employee_name} tarafından güncellendi.',
                    'zh' => '发票状态已由 {employee_name} 更新.',
                    'he' => 'סטטוס החשבונית עודכן על ידי {employee_name}.',
                    'pt' => 'Status da fatura atualizado por {employee_name}.',
                ],
            ],

            'new_project' => [
                'variables' => '{
                    "project Name" : "project_name",
                    "Client Name" : "client_name",
                    "Company Name" : "company_name",
                    "Employee Name" : "employee_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم إنشاء {project_name} بواسطة {employee_name}.',
                    'da' => '{project_name} oprettet af {employee_name}.',
                    'de' => '{project_name} erstellt von {employee_name}.',
                    'en' => '{project_name} created by {employee_name}.',
                    'es' => '{project_name} creado por {employee_name}.',
                    'fr' => '{project_name} créé par {employee_name}.',
                    'it' => '{project_name} creato da {employee_name}.',
                    'ja' => '{employee_name} によって作成された {project_name}.',
                    'nl' => '{project_name} gemaakt door {employee_name}.',
                    'pl' => '{project_name} utworzony przez {employee_name}.',
                    'ru' => '{project_name} создан {employee_name}.',
                    'tr' => '{project_name}, {employee_name} tarafından oluşturuldu.',
                    'zh' => '由 {employee_name} 创建的 {project_name}.',
                    'he' => '{project_name} נוצר על ידי {employee_name}.',
                    'pt' => '{project_name} criado por {employee_name}.',
                ],
            ],

            'new_milestone' => [
                'variables' => '{
                    "Milestone Name" : "milestone_name",
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "Client Name" : "client_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'حدث جديد تم إنشاؤه بواسطة {milestone_company_name}.',
                    'da' => 'Ny milepæl oprettet af {milestone_company_name}.',
                    'de' => 'Neuer Meilenstein erstellt von {milestone_company_name}.',
                    'en' => 'New Milestone created by {milestone_company_name}.',
                    'es' => 'Nuevo hito creado por {milestone_company_name}.',
                    'fr' => 'Nouvelle étape créée par {milestone_company_name}.',
                    'it' => 'Nuovo traguardo creato da {milestone_company_name}.',
                    'ja' => '{milestone_company_name} によって作成された新しいマイルストーン。',
                    'nl' => 'Nieuwe mijlpaal gemaakt door {milestone_company_name}.',
                    'pl' => 'Nowy kamień milowy utworzony przez {milestone_company_name}.',
                    'ru' => 'Новый этап создан {milestone_company_name}.',
                    'tr' => '{milestone_company_name} tarafından oluşturulan yeni Dönüm Noktası.',
                    'zh' => '由 {milestone_company_name} 创建的新里程碑.',
                    'he' => 'אבן דרך חדשה שנוצרה על ידי {milestone_company_name}.',
                    'pt' => 'Novo marco criado por {milestone_company_name}.',
                ],
            ],

            'milestone_status_update' => [
                'variables' => '{
                    "Milestone Name" : "milestone_name",
                    "Milestone Old Status" : "milestone_old_status",
                    "Milestone New Status" : "milestone_new_status",
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم تحديث حالة الإنجاز من قبل {employ_name}.',
                    'da' => 'Milepælsstatus opdateret af {employee_name}.',
                    'de' => 'Meilensteinstatus aktualisiert von {employee_name}.',
                    'en' => 'Milestone status updated by {employee_name}.',
                    'es' => 'Estado de hito actualizado por {employee_name}.',
                    'fr' => "Statut d'étape mis à jour par {employee_name}.",
                    'it' => 'Stato traguardo aggiornato da {employee_name}.',
                    'ja' => '{employee_name} によってマイルストーン ステータスが更新されました。',
                    'nl' => 'Mijlpaalstatus geüpdatet door {employee_name}.',
                    'pl' => 'Status kamienia milowego został zaktualizowany przez {employee_name}.',
                    'ru' => 'Статус вехи обновлен пользователем {employee_name}.',
                    'tr' => 'Aşama durumu {employee_name} tarafından güncellendi.',
                    'zh' => '{employee_name} 更新了里程碑状态.',
                    'he' => 'סטטוס אבן דרך עודכן על ידי {employee_name}.',
                    'pt' => 'Status do marco atualizado por {employee_name}.',
                ],
            ],

            'new_task' => [
                'variables' => '{
                    "Task Name" : "task_name",
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم إنشاء {task_name} لـ {project_name} بواسطة {employee_name}.',
                    'da' => '{task_name} af {project_name} oprettet af {employee_name}.',
                    'de' => '{task_name} von {project_name} erstellt von {employee_name}.',
                    'en' => '{task_name} of {project_name} created by {employee_name}.',
                    'es' => '{task_name} de {project_name} creado por {employee_name}.',
                    'fr' => "{task_name} de {project_name} créé par {employee_name}.",
                    'it' => '{task_name} di {project_name} creato da {employee_name}.',
                    'ja' => '{employee_name} によって作成された {project_name} の {task_name}。',
                    'nl' => '{task_name} van {project_name} gemaakt door {employee_name}.',
                    'pl' => '{task_name} z {project_name} utworzone przez {employee_name}.',
                    'ru' => '{task_name} из {project_name}, созданного {employee_name}.',
                    'tr' => '{project_name} projesinden {task_name}, {employee_name} tarafından oluşturuldu.',
                    'zh' => '由 {employee_name} 创建的 {project_name} 的 {task_name}.',
                    'he' => '{task_name} של {project_name} נוצר על ידי {employee_name}.',
                    'pt' => '{task_name} de {project_name} criado por {employee_name}.',
                ],
            ],

            'task_move' => [
                'variables' => '{
                    "Task Name" : "task_name",
                    "Project Name" : "project_name",
                    "Task Old Status" : "old_status",
                    "Task New Status" : "new_status",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم تغيير حالة {task_name} من {task_old_stage} إلى {task_new_stage}.',
                    'da' => 'Status for {task_name} ændret fra {task_old_stage} til {task_new_stage}.',
                    'de' => 'Der Status von {task_name} wurde von {task_old_stage} in {task_new_stage} geändert.',
                    'en' => '{task_name} status changed from {task_old_stage} to {task_new_stage}.',
                    'es' => 'El estado de {task_name} cambió de {task_old_stage} a {task_new_stage}.',
                    'fr' => "Le statut de {task_name} est passé de {task_old_stage} à {task_new_stage}.",
                    'it' => 'Lo stato di {task_name} è cambiato da {task_old_stage} a {task_new_stage}.',
                    'ja' => '{task_name} のステータスが {task_old_stage} から {task_new_stage} に変更されました。',
                    'nl' => '{task_name} status gewijzigd van {task_old_stage} in {task_new_stage}.',
                    'pl' => 'Status zadania {task_name} został zmieniony z {task_old_stage} na {task_new_stage}.',
                    'ru' => 'Статус {task_name} изменен с {task_old_stage} на {task_new_stage}.',
                    'tr' => '{task_name} durumu, {task_old_stage} iken {task_new_stage} olarak değiştirildi.',
                    'zh' => '{task_name} 状态从 {task_old_stage} 更改为 {task_new_stage}.',
                    'he' => 'סטטוס {task_name} השתנה מ-{task_old_stage} ל-{task_new_stage}.',
                    'pt' => '{task_name} status alterado de {task_old_stage} para {task_new_stage}.',
                ],
            ],

            'task_comment' => [
                'variables' => '{
                    "Task Name" : "task_name",
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تمت إضافة التعليق في {task_name}.',
                    'da' => 'Kommentar tilføjet i {task_name}.',
                    'de' => 'Kommentar hinzugefügt in {task_name}.',
                    'en' => 'Comment added in {task_name}.',
                    'es' => 'Comentario añadido en {task_name}.',
                    'fr' => "Commentaire ajouté dans {task_name}.",
                    'it' => 'Commento aggiunto in {task_name}.',
                    'ja' => '{task_name} にコメントが追加されました。',
                    'nl' => 'Opmerking toegevoegd in {task_name}.',
                    'pl' => 'Dodano komentarz w zadaniu {task_name}.',
                    'ru' => 'Комментарий добавлен в {task_name}.',
                    'tr' => '{task_name} görevine yorum eklendi.',
                    'zh' => '在 {task_name} 中添加了评论.',
                    'he' => 'תגובה נוספה ב-{task_name}.',
                    'pt' => 'Comentário adicionado em {task_name}.',
                ],
            ],

            'invoice_payment' => [
                'variables' => '{
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "Invoice Id" : "invoice_id",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تسديد فاتورة بمبلغ {invoice_id} بقيمة {paid_amount} ، والمبلغ المتبقي هو {remaining_amount}.',
                    'da' => 'Fakturabetaling foretages for {invoice_id} beløb på {paid_amount}, resterende beløb er {remaining_amount}.',
                    'de' => 'Rechnungszahlung über {invoice_id} Betrag von {paid_amount}, verbleibender Betrag ist {remaining_amount}.',
                    'en' => 'Invoice payment make for {invoice_id} amount of {paid_amount}, remaining amount is {remaining_amount}.',
                    'es' => 'Realice el pago de la factura por {invoice_id} cantidad de {paid_amount}, la cantidad restante es {remaining_amount}.',
                    'fr' => "Paiement de la facture pour un montant de {invoice_id} de {paid_amount}, le montant restant est de {remaining_amount}.",
                    'it' => "Pagamento della fattura per un importo di {invoice_id} di {paid_amount}, l'importo rimanente è di {remaining_amount}.",
                    'ja' => '{invoice_id} の {paid_amount} の請求書の支払いが行われ、残りの金額は {remaining_amount} です。',
                    'nl' => 'Factuurbetaling voor {invoice_id} bedrag van {paid_amount}, resterend bedrag is {remaining_amount}.',
                    'pl' => 'Dokonano płatności za fakturę na {invoice_id} kwotę {paid_amount}, pozostała kwota to {remaining_amount}.',
                    'ru' => 'Оплата счета производится на {invoice_id} сумму {paid_amount}, оставшаяся сумма составляет {remaining_amount}.',
                    'tr' => '{invoice_id} tutarı için fatura ödemesi yapın {paid_amount}, kalan tutar {remaining_amount}.',
                    'zh' => '发票付款金额为 {invoice_id}，金额为 {paid_amount}，剩余金额为 {remaining_amount}.',
                    'he' => 'תשלום חשבונית בוצע בסכום {invoice_id} של {paid_amount}, הסכום הנותר הוא {remaining_amount}.',
                    'pt' => 'O pagamento da fatura é feito para {invoice_id} valor de {paid_amount}, o valor restante é {remaining_amount}.',
                ],
            ],
        ],

        'telegram' => [

            'lead_create' => [
                'variables' => '{
                    "Employee": "name",
                    "Employee Email": "employee_email",
                    "Lead Name": "lead_name",
                    "URL": "url",
                    "Company Name": "lead_company_name",
                    "App Name": "app_name",
                    "App Url": "app_url"
                    }',
                'lang' => [
                    'ar' => 'عميل محتمل جديد تم إنشاؤه بواسطة {lead_company_name}.',
                    'da' => 'Nyt kundeemne oprettet af {lead_company_name}.',
                    'de' => 'Neuer Lead erstellt von {lead_company_name}.',
                    'en' => 'New Lead created by {lead_company_name}.',
                    'es' => 'Nueva Lead creada por {lead_company_name}.',
                    'fr' => 'Nouveau prospect créé par {lead_company_name}.',
                    'it' => 'Nuovo lead creato da {lead_company_name}.',
                    'ja' => '{lead_company_name} によって作成された新しいリード.',
                    'nl' => 'Nieuwe lead gemaakt door {lead_company_name}.',
                    'pl' => 'Nowy potencjalny klient utworzony przez {lead_company_name}.',
                    'ru' => 'Новый интерес создан {lead_company_name}.',
                    'tr' => '{lead_company_name} tarafından oluşturulan yeni Potansiyel Müşteri.',
                    'zh' => '由 {lead_company_name} 创建的新潜在客户.',
                    'he' => 'ליד חדש נוצר על ידי {lead_company_name}.',
                    'pt' => 'Novo Lead criado por {lead_company_name}.',
                ],
            ],

            'new_estimation' => [
                'variables' => '{
                    "Estimation Id" : "estimation_name",
                    "App Name" : "app_name",
                    "Estimation Client" : "estimation_client",
                    "Company Name" : "company_name",
                    "Estimation Status" : "estimation_status",
                    "App Url" : "app_url"
                }',
                'lang' => [
                    'ar' => 'تم إنشاء تقدير جديد بواسطة {employee_name}.',
                    'da' => 'Nyt estimat oprettet af {employee_name}.',
                    'de' => 'Neue Schätzung erstellt von {employee_name}.',
                    'en' => 'New Estimation Created by {employee_name}.',
                    'es' => 'Nueva estimación creada por {employee_name}.',
                    'fr' => 'Nouvelle estimation créée par {employee_name}.',
                    'it' => 'Nuova stima creata da {employee_name}.',
                    'ja' => '{employee_name} によって新しい見積もりが作成されました。',
                    'nl' => 'Nieuwe schatting gemaakt door {employee_name}.',
                    'pl' => 'Nowe oszacowanie utworzone przez {employee_name}.',
                    'ru' => 'Новая оценка создана {employee_name}.',
                    'tr' => '{employee_name} tarafından oluşturulan Yeni Tahmin.',
                    'zh' => '由 {employee_name} 创建的新估算。',
                    'he' => 'הערכה חדשה נוצרה על ידי {employee_name}.',
                    'pt' => 'Nova estimativa criada por {employee_name}.',
                ],
            ],

            'new_invoice' => [
                'variables' => '{
                    "Invoice Id" : "invoice_id",
                    "Client Name" : "client_name",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',
                'lang' => [
                    'ar' => 'فاتورة جديدة أنشأها {employee_name}',
                    'da' => 'Ny faktura oprettet af {employee_name}',
                    'de' => 'Neue Rechnung erstellt von {employee_name}',
                    'en' => 'New Invoice created by {employee_name}',
                    'es' => 'Nueva factura creada por {employee_name}',
                    'fr' => 'Nouvelle facture créée par {employee_name}',
                    'it' => 'Nuova fattura creata da {employee_name}',
                    'ja' => '{employee_name} によって作成された新しい請求書.',
                    'nl' => 'Nieuwe factuur gemaakt door {employee_name}',
                    'pl' => 'Nowa faktura utworzona przez {employee_name}',
                    'ru' => 'Новый счет-фактура, созданный {employee_name}',
                    'tr' => '{employee_name} tarafından oluşturulan Yeni Fatura',
                    'zh' => '由 {employee_name} 创建的新发票',
                    'he' => 'חשבונית חדשה שנוצרה על ידי {employee_name}',
                    'pt' => 'Nova fatura criada por {employee_name}',
                ],
            ],

            'invoice_status_update' => [
                'variables' => '{
                    "Invoice Id" : "invoice_id",
                    "Client Name" : "client_name",
                    "Company Name" : "company_name",
                    "Invoice Old Status" : "invoice_old_status",
                    "Invoice New Status" : "invoice_new_status",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم تحديث حالة الفاتورة بواسطة {employee_name}.',
                    'da' => 'Fakturastatus opdateret af {employee_name}.',
                    'de' => 'Rechnungsstatus aktualisiert von {employee_name}.',
                    'en' => 'Invoice status updated by {employee_name}.',
                    'es' => 'Estado de la factura actualizado por {employee_name}.',
                    'fr' => 'État de la facture mis à jour par {employee_name}.',
                    'it' => 'Stato della fattura aggiornato da {employee_name}.',
                    'ja' => '請求書のステータスは {employee_name} によって更新されました。',
                    'nl' => 'Factuurstatus bijgewerkt door {employee_name}.',
                    'pl' => 'Status faktury został zaktualizowany przez {employee_name}.',
                    'ru' => 'Статус счета обновлен пользователем {employee_name}.',
                    'tr' => 'Fatura durumu {employee_name} tarafından güncellendi.',
                    'zh' => '发票状态已由 {employee_name} 更新.',
                    'he' => 'סטטוס החשבונית עודכן על ידי {employee_name}.',
                    'pt' => 'Status da fatura atualizado por {employee_name}.',
                ],
            ],

            'new_project' => [
                'variables' => '{
                    "project Name" : "project_name",
                    "Client Name" : "client_name",
                    "Company Name" : "company_name",
                    "Employee Name" : "employee_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم إنشاء {project_name} بواسطة {employee_name}.',
                    'da' => '{project_name} oprettet af {employee_name}.',
                    'de' => '{project_name} erstellt von {employee_name}.',
                    'en' => '{project_name} created by {employee_name}.',
                    'es' => '{project_name} creado por {employee_name}.',
                    'fr' => '{project_name} créé par {employee_name}.',
                    'it' => '{project_name} creato da {employee_name}.',
                    'ja' => '{employee_name} によって作成された {project_name}.',
                    'nl' => '{project_name} gemaakt door {employee_name}.',
                    'pl' => '{project_name} utworzony przez {employee_name}.',
                    'ru' => '{project_name} создан {employee_name}.',
                    'tr' => '{project_name}, {employee_name} tarafından oluşturuldu.',
                    'zh' => '由 {employee_name} 创建的 {project_name}.',
                    'he' => '{project_name} נוצר על ידי {employee_name}.',
                    'pt' => '{project_name} criado por {employee_name}.',
                ]
            ],

            'new_milestone' => [
                'variables' => '{
                    "Milestone Name" : "milestone_name",
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "Client Name" : "client_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'حدث جديد تم إنشاؤه بواسطة {employee_name}.',
                    'da' => 'Ny milepæl oprettet af {employee_name}.',
                    'de' => 'Neuer Meilenstein erstellt von {employee_name}.',
                    'en' => 'New Milestone created by {employee_name}.',
                    'es' => 'Nuevo hito creado por {employee_name}.',
                    'fr' => 'Nouvelle étape créée par {employee_name}.',
                    'it' => 'Nuovo traguardo creato da {employee_name}.',
                    'ja' => 'employee_name} によって作成された新しいマイルストーン。',
                    'nl' => 'Nieuwe mijlpaal gemaakt door {employee_name}.',
                    'pl' => 'Nowy kamień milowy utworzony przez {employee_name}.',
                    'ru' => 'Новый этап создан {employee_name}.',
                    'tr' => '{employee_name} tarafından oluşturulan yeni Dönüm Noktası.',
                    'zh' => '{employee_name} 创建的新里程碑.',
                    'he' => 'אבן דרך חדשה שנוצרה על ידי {employee_name}.',
                    'pt' => 'Novo marco criado por {employee_name}.',
                ],
            ],

            'milestone_status_update' => [
                'variables' => '{
                    "Milestone Name" : "milestone_name",
                    "Milestone Old Status" : "milestone_old_status",
                    "Milestone New Status" : "milestone_new_status",
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم تحديث حالة الإنجاز من قبل {employee_name}.',
                    'da' => 'Milepælsstatus opdateret af {employee_name}.',
                    'de' => 'Meilensteinstatus aktualisiert von {employee_name}.',
                    'en' => 'Milestone status updated by {employee_name}.',
                    'es' => 'Estado de hito actualizado por {employee_name}.',
                    'fr' => "Statut d'étape mis à jour par {employee_name}.",
                    'it' => 'Stato traguardo aggiornato da {employee_name}.',
                    'ja' => '{employee_name} によってマイルストーン ステータスが更新されました。',
                    'nl' => 'Mijlpaalstatus geüpdatet door {employee_name}.',
                    'pl' => 'Status kamienia milowego został zaktualizowany przez {employee_name}.',
                    'ru' => 'Статус вехи обновлен пользователем {employee_name}.',
                    'tr' => 'Aşama durumu {employee_name} tarafından güncellendi.',
                    'zh' => '{employee_name} 更新了里程碑状态.',
                    'he' => 'סטטוס אבן דרך עודכן על ידי {employee_name}.',
                    'pt' => 'Status do marco atualizado por {employee_name}.',
                ],
            ],

            'new_task' => [
                'variables' => '{
                    "Task Name" : "task_name",
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم إنشاء {task_name} لـ {project_name} بواسطة {employee_name}.',
                    'da' => '{task_name} af {project_name} oprettet af {employee_name}.',
                    'de' => '{task_name} von {project_name} erstellt von {employee_name}.',
                    'en' => '{task_name} of {project_name} created by {employee_name}.',
                    'es' => '{task_name} de {project_name} creado por {employee_name}.',
                    'fr' => "{task_name} de {project_name} créé par {employee_name}.",
                    'it' => '{task_name} di {project_name} creato da {employee_name}.',
                    'ja' => '{employee_name} によって作成された {project_name} の {task_name}。',
                    'nl' => '{task_name} van {project_name} gemaakt door {employee_name}.',
                    'pl' => '{task_name} z {project_name} utworzone przez {employee_name}.',
                    'ru' => '{task_name} из {project_name}, созданного {employee_name}.',
                    'tr' => '{project_name} projesinden {task_name}, {employee_name} tarafından oluşturuldu.',
                    'zh' => '由 {employee_name} 创建的 {project_name} 的 {task_name}.',
                    'he' => '{task_name} של {project_name} נוצר על ידי {employee_name}.',
                    'pt' => '{task_name} of {project_name} criado por {employee_name}.',
                ],
            ],

            'task_move' => [
                'variables' => '{
                    "Task Name" : "task_name",
                    "Project Name" : "project_name",
                    "Task New Status" : "task_old_status",
                    "Task Old Status" : "task_new_status",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تم تغيير حالة {task_name} من {task_old_status} إلى {task_new_status}.',
                    'da' => 'Status for {task_name} ændret fra {task_old_status} til {task_new_status}.',
                    'de' => 'Der Status von {task_name} wurde von {task_old_status} in {task_new_status} geändert.',
                    'en' => '{task_name} status changed from {task_old_status} to {task_new_status}.',
                    'es' => 'El estado de {task_name} cambió de {task_old_status} a {task_new_status}.',
                    'fr' => "Le statut de {task_name} est passé de {task_old_status} à {task_new_status}.",
                    'it' => 'Lo stato di {task_name} è cambiato da {task_old_status} a {task_new_status}.',
                    'ja' => '{task_name} のステータスが {task_old_status} から {task_new_status} に変更されました。',
                    'nl' => '{task_name} status gewijzigd van {task_old_status} in {task_new_status}.',
                    'pl' => 'Status zadania {task_name} został zmieniony z {task_old_status} na {task_new_status}.',
                    'ru' => 'Статус {task_name} изменен с {task_old_status} на {task_new_status}.',
                    'tr' => '{task_name} durumu, {task_old_status} iken {task_new_status} olarak değiştirildi.',
                    'zh' => '{task_name} 状态从 {task_old_status} 更改为 {task_new_status}.',
                    'he' => 'סטטוס {task_name} השתנה מ-{task_old_status} ל-{task_new_status}.',
                    'pt' => 'O status de {task_name} mudou de {task_old_status} para {task_new_status}.',
                ],
            ],

            'task_comment' => [
                'variables' => '{
                    "Task Name" : "task_name",
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تمت إضافة التعليق في {task_name}.',
                    'da' => 'Kommentar tilføjet i {task_name}.',
                    'de' => 'Kommentar hinzugefügt in {task_name}.',
                    'en' => 'Comment added in {task_name}.',
                    'es' => 'Comentario añadido en {task_name}.',
                    'fr' => "Commentaire ajouté dans {task_name}.",
                    'it' => 'Commento aggiunto in {task_name}.',
                    'ja' => '{task_name} にコメントが追加されました。',
                    'nl' => 'Opmerking toegevoegd in {task_name}.',
                    'pl' => 'Dodano komentarz w zadaniu {task_name}.',
                    'ru' => 'Комментарий добавлен в {task_name}.',
                    'tr' => '{task_name} görevine yorum eklendi.',
                    'zh' => '在 {task_name} 中添加了评论.',
                    'he' => 'תגובה נוספה ב-{task_name}.',
                    'pt' => 'Comentário adicionado em {task_name}.',
                ],
            ],

            'invoice_payment' => [
                'variables' => '{
                    "Project Name" : "project_name",
                    "Company Name" : "company_name",
                    "Invoice Id" : "invoice_id",
                    "App Name" : "app_name",
                    "App Url" : "app_url"
                }',

                'lang' => [
                    'ar' => 'تسديد فاتورة بمبلغ {invoice_id} بقيمة {paid_amount} ، والمبلغ المتبقي هو {remaining_amount}.',
                    'da' => 'Fakturabetaling foretages for {invoice_id} beløb på {paid_amount}, resterende beløb er {remaining_amount}.',
                    'de' => 'Rechnungszahlung über {invoice_id} Betrag von {paid_amount}, verbleibender Betrag ist {remaining_amount}.',
                    'en' => 'Invoice payment make for {invoice_id} amount of {paid_amount}, remaining amount is {remaining_amount}.',
                    'es' => 'Realice el pago de la factura por {invoice_id} cantidad de {paid_amount}, la cantidad restante es {remaining_amount}.',
                    'fr' => "Paiement de la facture pour un montant de {invoice_id} de {paid_amount}, le montant restant est de {remaining_amount}.",
                    'it' => "Pagamento della fattura per un importo di {invoice_id} di {paid_amount}, l'importo rimanente è di {remaining_amount}.",
                    'ja' => '{invoice_id} の {paid_amount} の請求書の支払いが行われ、残りの金額は {remaining_amount} です。',
                    'nl' => 'Factuurbetaling voor {invoice_id} bedrag van {paid_amount}, resterend bedrag is {remaining_amount}.',
                    'pl' => 'Dokonano płatności za fakturę na {invoice_id} kwotę {paid_amount}, pozostała kwota to {remaining_amount}.',
                    'ru' => 'Оплата счета производится на {invoice_id} сумму {paid_amount}, оставшаяся сумма составляет {remaining_amount}.',
                    'tr' => '{invoice_id} tutarı için fatura ödemesi yapın {paid_amount}, kalan tutar {remaining_amount}.',
                    'zh' => '发票付款金额为 {invoice_id}，金额为 {paid_amount}，剩余金额为 {remaining_amount}.',
                    'he' => 'תשלום חשבונית בוצע בסכום {invoice_id} של {paid_amount}, הסכום הנותר הוא {remaining_amount}.',
                    'pt' => 'O pagamento da fatura é feito para {invoice_id} valor de {paid_amount}, o valor restante é {remaining_amount}.',
                ],
            ],
        ],
      ];

    $user = User::where('type', 'super admin')->first();

    foreach($types as $t)
        {
            foreach($notifications as $k => $n)
            {
                $ntfy = NotificationTemplates::where('slug',$k)->where('type',$t)->count();
                if($ntfy == 0)
                {
                    $new = new NotificationTemplates();
                    $new->name = $n;
                    $new->type = $t;
                    $new->slug = $k;
                    $new->save();

                    foreach($defaultTemplate[$t][$k]['lang'] as $lang => $content)
                    {
                        NotificationTemplateLangs::create(
                            [
                                'parent_id' => $new->id,
                                'lang' => $lang,
                                'variables' => $defaultTemplate[$t][$k]['variables'],
                                'content' => $content,
                                // supar admin get and set that id
                                'created_by' => !empty($user) ? $user->id : 1,
                            ]
                        );
                    }
                }
            }
        }
    }
}

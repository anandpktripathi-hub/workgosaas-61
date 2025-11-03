<?php

namespace App\Http\Controllers;

use File;
use App\Models\Bug;
use App\Models\Plan;
use App\Models\Task;
use App\Models\User;
use App\Models\Leads;
use App\Models\Client;
use App\Models\Labels;
use App\Models\Utility;
use App\Models\Invoice;
use App\Models\BugFile;
use App\Models\Comment;
use App\Models\Projects;
use App\Models\TaskFile;
use App\Models\CheckList;
use App\Models\BugStatus;
use App\Models\Milestone;
use App\Models\Timesheet;
use App\Exports\bugExport;
use App\Models\BugComment;
use App\Models\ProjectFile;
use App\Models\TimeTracker;
use App\Models\ActivityLog;
use App\Models\Userprojects;
use Illuminate\Http\Request;
use App\Models\Projectstages;
use App\Exports\projectsExport;
use App\Imports\projectsImport;
use App\Exports\timesheetExport;
use App\Models\ClientPermission;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProjectsController extends Controller
{
    public function index()
    {
        if (Auth::user()->can('manage project')) {
            $user = Auth::user();
            if ($user->type == 'client') {
                $projects = Projects::where('client', '=', $user->id)->get();

            } else {
                $projects = $user->projects;

            }

            $project_status = Projects::$project_status;

            return view('projects.index', compact('projects', 'project_status'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function bugexport($id)
    {
        $name = 'bug_' . date('Y-m-d i:h:s');
        $data = Excel::download(new bugExport($id), $name . '.xlsx');

        return $data;
    }

    public function importFile()
    {
        return view('projects.import');
    }

    public function import(Request $request)
    {
        $rules = [
            'file' => 'required|mimes:csv,txt',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->back()->with('error', $messages->first());
        }

        $customers = (new projectsImport())->toArray(request()->file('file'))[0];

        $data                       = [];
        $data['basic_details']      = 'on';
        $data['member']             = 'on';
        $data['milestone']          = 'on';
        $data['activity']           = 'on';
        $data['attachment']         = 'on';
        $data['bug_report']         = 'on';
        $data['task']               = 'on';
        $data['tracker_details']    = 'on';
        $data['timesheet']          = 'on';
        $data['password_protected'] = 'off';

        $totalCustomer = count($customers) - 1;
        $errorArray = [];
        for ($i = 1; $i <= count($customers) - 1; $i++) {
            $customer = $customers[$i];
            $customerData = new Projects();

            $customerData->name            = $customer[0];
            $customerData->price           = $customer[1];
            $customerData->start_date      = $customer[2];
            $customerData->due_date        = $customer[3];
            $customerData->client          = $customer[4];
            $customerData->description     = $customer[5];
            $customerData->label           = $customer[6];
            $customerData->lead            = $customer[7];
            $customerData->copylinksetting = json_encode($data);
            $customerData->created_by      = \Auth::user()->creatorId();

            if (empty($customerData)) {
                $errorArray[] = $customerData;

            } else {
                $customerData->save();
            }
            $userproject             = new Userprojects();
            $userproject->user_id    = Auth::user()->creatorId();
            $userproject->project_id = $customerData->id;

            $userproject->save();

            if (empty($customerData)) {
                $errorArray[] = $userproject;

            } else {
                $userproject->save();
            }
        }

        $errorRecord = [];
        if (empty($errorArray)) {
            $data['status'] = 'success';
            $data['msg'] = __('Record successfully imported');
        } else {
            $data['status'] = 'error';
            $data['msg'] = count($errorArray) . ' ' . __('Record imported fail out of' . ' ' . $totalCustomer . ' ' . 'record');

            foreach ($errorArray as $errorData) {
                $errorRecord[] = implode(',', $errorData);
            }
            \Session::put('errorArray', $errorRecord);
        }
        return redirect()->back()->with($data['status'], $data['msg']);
    }

    public function exporttimesheet()
    {
        $name = 'timesheet_' . date('Y-m-d i:h:s');
        $data = Excel::download(new timesheetExport(), $name . '.xlsx');

        return $data;
    }

    public function export()
    {
        $name = 'projects_' . date('Y-m-d i:h:s');
        $data = Excel::download(new projectsExport(), $name . '.xlsx');

        return $data;
    }

    public function create()
    {
        if (Auth::user()->can('create project')) {
            $users = User::where('created_by', '=', Auth::user()->creatorId())->where('type', '!=', 'client')->get()->pluck('name', 'id');
            $clients = User::where('created_by', '=', Auth::user()->creatorId())->where('type', '=', 'client')->get()->pluck('name', 'id');
            $labels = Labels::where('created_by', '=', Auth::user()->creatorId())->get();
            $leads = Leads::where('created_by', '=', Auth::user()->creatorId())->get()->pluck('name', 'id');

            $clients->prepend('Select Client', '');
            $users->prepend('Select User', '');
            $leads->prepend('Select Lead', '');

            return view('projects.create', compact('clients', 'labels', 'users', 'leads'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function store(Request $request)
    {
        if (Auth::user()->can('create project')) {

            $validator = Validator::make(
                $request->all(), [
                    'name' => 'required|max:20',
                    'price' => 'required',
                    'start_date' => 'required',
                    'due_date' => 'required',
                    'label' => 'required',
                    'user' => 'required',
                    'lead' => 'required',
                    'description' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->route('projects.index')->with('error', $messages->first());
            }

            $objUser = Auth::user()->creatorId();
            $objUser = User::find($objUser);

            $total_client = $objUser->countProject();
            $plan = Plan::find($objUser->plan);

            $data                       = [];
            $data['basic_details']      = 'on';
            $data['member']             = 'on';
            $data['milestone']          = 'on';
            $data['activity']           = 'on';
            $data['attachment']         = 'on';
            $data['bug_report']         = 'on';
            $data['task']               = 'on';
            $data['tracker_details']    = 'on';
            $data['timesheet']          = 'on';
            $data['password_protected'] = 'off';

            if ($total_client < $plan->max_clients || $plan->max_clients == -1) {

                $project                  = new Projects();
                $project->name            = $request->name;
                $project->price           = $request->price;
                $project->start_date      = $request->start_date;
                $project->due_date        = $request->due_date;
                $project->client          = $request->client;
                $project->label           = $request->label;
                $project->description     = $request->description;
                $project->lead            = $request->lead;
                $project->created_by      = Auth::user()->creatorId();
                $project->copylinksetting = json_encode($data);
                $project->save();

                $userproject = new Userprojects();
                if(\Auth::user()->type == 'company'){
                    $userproject->user_id    = Auth::user()->creatorId();
                }
                else{
                    $userproject->user_id    = Auth::user()->id;
                }
                $userproject->project_id = $project->id;
                $userproject->save();

                $project = Projects::find($project->id);
                $projectArr = [
                    'project_id' => $project->id,
                    'name'       => $project->name,
                    'updated_by' => Auth::user()->id,
                ];

                $pArr = [
                    'project_name'   => $project->name,
                    'project_label'  => $project->label()->name,
                    'project_status' => Projects::$project_status[$project->status],
                ];

                $settings = Utility::settings(Auth::user()->creatorId());
                if (isset($settings['project_notificaation']) && $settings['project_notificaation'] == 1) {

                    $uArr = [
                        'project_name'  => $project->name,
                        'employee_name' => \Auth::user()->name,
                    ];
                    Utility::send_slack_msg('new_project' , $uArr);
                }
                if (isset($settings['telegram_project_notificaation']) && $settings['telegram_project_notificaation'] == 1) {
                    // $msg = $project->name . " created by " . \Auth::user()->name . '.';
                    $uArr = [
                        'project_name'  => $project->name,
                        'employee_name' => \Auth::user()->name,
                ];
                    Utility::send_telegram_msg('new_project' , $uArr);
                }

                foreach ($request->user as $key => $user) {
                    $userproject             = new Userprojects();
                    $userproject->user_id    = $user;
                    $userproject->project_id = $project->id;
                    $userproject->save();

                    Utility::sendNotification('assign_project', $user, $projectArr);
                    Utility::sendEmailTemplate('Project Assigned', $user, $pArr);
                }

                Utility::sendNotification('assign_project', $request->client, $projectArr);
                $resp = Utility::sendEmailTemplate('Project Assigned', $request->client, $pArr);

                $permissions = Projects::$permission;
                ClientPermission::create(
                    [
                        'client_id'   => $project->client,
                        'project_id'  => $project->id,
                        'permissions' => implode(',', $permissions),
                    ]
                );

                $module = "New Project";
                $webhook = Utility::webhookSetting($module);
                if ($webhook) {
                    $parameter = json_encode($project);

                    // 1 parameter is URL , 2  (Data) parameter is data , 3 parameter is method
                    $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);

                    if ($status == true) {
                        return redirect()->back()->with('success', __('Project successfully created.'));
                    } else {
                        return redirect()->back()->with('error', __('Lead call failed.'));
                    }
                }

                return redirect()->back()->with('success', __('Project successfully created.') . (($resp['is_success'] == false && !empty($resp['error'])) ? '<br> <span class="text-danger">' . $resp['error'] . '</span>' : ''));
            } else {
                return redirect()->back()->with('error', __('Your project limit is over, Please upgrade plan.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function edit($id)
    {
        if (Auth::user()->can('edit project')) {
            $clients = User::where('created_by', '=', Auth::user()->creatorId())->where('type', '=', 'client')->get()->pluck('name', 'id');
            $labels = Labels::where('created_by', '=', Auth::user()->creatorId())->get();
            $leads = Leads::where('created_by', '=', Auth::user()->creatorId())->get()->pluck('name', 'id');
            $project = Projects::findOrfail($id);
            if ($project->created_by == Auth::user()->creatorId()) {
                return view('projects.edit', compact('project', 'clients', 'labels', 'leads'));
            } else {
                return response()->json(['error' => __('Permission denied.')], 401);
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function show($project_id)
    {
        $usr = Auth::user();

        if ($usr->can('show project')) {
            $project = Projects::where('id', $project_id)->first();

            $project->client = User::find($project->client);

            if (!empty($project) && $project->created_by == $usr->creatorId()) {
                if ($usr->type != 'company') {
                    $arrProjectUsers = $project->project_user()->pluck('user_id')->toArray();
                    array_push($arrProjectUsers, $project->client->id);

                    if (!in_array($usr->id, $arrProjectUsers)) {
                        return redirect()->back()->with('error', __('Permission denied.'));
                    }
                }

                $project_status = Projects::$project_status;
                $permissions = $project->client_project_permission();
                $perArr = (!empty($permissions) ? explode(',', $permissions->permissions) : []);

                return view('projects.show', compact('project', 'project_status', 'perArr'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->can('edit project')) {
            $project = Projects::findOrfail($id);
            if ($project->created_by == Auth::user()->creatorId()) {
                $validator = Validator::make(
                    $request->all(), [
                        'name' => 'required|max:20',
                        'price' => 'required',
                        'start_date' => 'required',
                        'due_date' => 'required',
                        'label' => 'required',
                        'lead' => 'required',
                        'client' => 'required',
                        'description' => 'required',
                    ]
                );

                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                $project->name        = $request->name;
                $project->price       = $request->price;
                $project->start_date  = $request->start_date;
                $project->due_date    = $request->due_date;
                $project->client      = $request->client;
                $project->label       = $request->label;
                $project->lead        = $request->lead;
                $project->description = $request->description;
                $project->save();

                ClientPermission::where('client_id', '=', $project->client)->where('project_id', '=', $project->id)->delete();
                $permissions = Projects::$permission;
                ClientPermission::create(
                    [
                        'client_id'   => $project->client,
                        'project_id'  => $project->id,
                        'permissions' => implode(',', $permissions),
                    ]
                );

                return redirect()->back()->with('success', __('Project successfully updated.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function updateStatus(Request $request, $id)
    {
        if (Auth::user()->can('edit project')) {
            $project = Projects::findOrfail($id);
            if ($project->created_by == Auth::user()->creatorId()) {
                $validator = Validator::make(
                    $request->all(), [
                        'status' => 'required',
                    ]
                );

                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', 'Project Status is required.');
                }

                $project->status = $request->status;
                $project->save();

                return redirect()->back()->with('success', __('Status Updated!'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        if (Auth::user()->can('delete project')) {
            $project = Projects::findOrfail($id);
            if ($project->created_by == Auth::user()->creatorId()) {
                Milestone::where('project_id', $id)->delete();
                Userprojects::where('project_id', $id)->delete();
                ActivityLog::where('project_id', $id)->delete();

                $projectFile = ProjectFile::select('file_path')->where('project_id', $id)->get()->map(
                    function ($file) {
                        $dir = storage_path('project_files/');
                        $file->file = $dir . $file->file;

                        return $file;
                    }
                );
                if (!empty($projectFile)) {
                    foreach ($projectFile->pluck('file_path') as $file) {
                        File::delete($file);
                    }
                }
                ProjectFile::where('project_id', $id)->delete();

                Invoice::where('project_id', $id)->update(array('project_id' => 0));
                $tasks     = Task::select('id')->where('project_id', $id)->get()->pluck('id');
                $comment   = Comment::whereIn('task_id', $tasks)->delete();
                $checklist = CheckList::whereIn('task_id', $tasks)->delete();

                $taskFile = TaskFile::select('file')->whereIn('task_id', $tasks)->get()->map(
                    function ($file) {
                        $dir = storage_path('tasks/');
                        $file->file = $dir . $file->file;

                        return $file;
                    }
                );
                if (!empty($taskFile)) {
                    foreach ($taskFile->pluck('file') as $file) {
                        \File::delete($file);
                    }
                }
                TaskFile::whereIn('task_id', $tasks)->delete();
                Task::where('project_id', $id)->delete();

                $project->delete();

                return redirect()->route('projects.index')->with('success', __('Project successfully deleted.'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function userInvite($project_id)
    {
        $assign_user = Userprojects::select('user_id')->where('project_id', $project_id)->get()->pluck('user_id');
        $employee    = User::where('created_by', '=', Auth::user()->creatorId())->where('type', '!=', 'client')->whereNotIn('id', $assign_user)->get()->pluck('name', 'id');

        return view('projects.invite', compact('employee', 'project_id'));
    }

    public function Invite(Request $request, $project_id)
    {
        if (Auth::user()->can('invite user project')) {
            $validator = Validator::make(
                $request->all(), [
                    'user' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->route('projects.show', $project_id)->with('error', $messages->first());
            }

            $project = Projects::find($project_id);

            $projectArr = [
                'project_id' => $project_id,
                'name' => $project->name,
                'updated_by' => Auth::user()->id,
            ];

            foreach ($request->user as $key => $user) {
                $userproject = new Userprojects();
                $userproject->user_id = $user;
                $userproject->project_id = $project_id;
                $userproject->save();

                Utility::sendNotification('assign_project', $user, $projectArr);
            }

            return redirect()->route('projects.show', $project_id)->with('success', __('User successfully Invited.'));
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function removeUser($id, $user_id)
    {
        if (Auth::user()->can('invite user project')) {
            $project = Projects::find($id);
            if ($project->created_by == Auth::user()->creatorId()) {
                Userprojects::where('project_id', '=', $id)->where('user_id', '=', $user_id)->delete();

                if((Auth::user()->type != 'company' && Auth::user()->id == $user_id)  || (Auth::user()->type != 'client' && Auth::user()->id == $user_id)){
                    return redirect()->route('project.index')->with('success', __('You removed from project Successfully.'));
                }
                else{
                    return redirect()->back()->with('success', __('User successfully removed!'));
                }
            } else {
                return redirect()->back()->with('error', __('Permission Denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function milestone($project_id)
    {
        $project = Projects::find($project_id);
        $status = Projects::$status;

        return view('projects.milestone', compact('project', 'status'));
    }

    public function milestoneStore(Request $request, $project_id)
    {
        $usr = Auth::user();
        $project = Projects::find($project_id);
        $userProject = Userprojects::where('project_id', '=', $project_id)->pluck('user_id')->toArray();

        $validator = Validator::make(
            $request->all(),[
                'title'      => 'required',
                'status'     => 'required',
                'cost'       => 'required',
                'start_date' => 'required',
                'due_date'   => 'required',
            ]
        );

        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->route('projects.show', $project_id)->with('error', $messages->first());
        }

        $milestone = new Milestone();
        $milestone->project_id  = $project->id;
        $milestone->title       = $request->title;
        $milestone->status      = $request->status;
        $milestone->start_date  = $request->start_date;
        $milestone->due_date    = $request->due_date;
        $milestone->cost        = $request->cost;
        $milestone->description = $request->description;
        $milestone->save();

        ActivityLog::create(
            [
                'user_id' => Auth::user()->creatorId(),
                'project_id' => $project->id,
                'log_type' => 'Create Milestone',
                'remark' => json_encode(['title' => $milestone->title]),
            ]
        );

        $projectArr = [
            'project_id' => $project->id,
            'name' => $project->name,
            'updated_by' => $usr->id,
        ];

        $settings = Utility::settings(Auth::user()->creatorId());
        if (isset($settings['milestone_notificaation']) && $settings['milestone_notificaation'] == 1) {
            $uArr = [
                'milestone_company_name' => \Auth::user()->name
            ];
            Utility::send_slack_msg('new_milestone', $uArr);
        }

        if (isset($settings['telegram_milestone_notificaation']) && $settings['telegram_milestone_notificaation'] == 1) {
            // $msg = "New Milestone created by  " . \Auth::user()->name . '.';
            $uArr = [
                'milestone_company_name' => \Auth::user()->name
            ];
            Utility::send_telegram_msg('new_milestone', $uArr);
        }

        foreach (array_merge($userProject, [$project->client]) as $u) {
            Utility::sendNotification('create_milestone', $u, $projectArr);
        }

        $module = "New Milestone";
        $webhook = Utility::webhookSetting($module);
        if ($webhook) {
            $parameter = json_encode($milestone);

            // 1 parameter is URL , 2  (Data) parameter is data , 3 parameter is method
            $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);

            if ($status == true) {
                return redirect()->back()->with('success', __('Milestone successfully created.'));
            } else {
                return redirect()->back()->with('error', __('Milestone call failed.'));
            }
        }

        return redirect()->back()->with('success', __('Milestone successfully created.'));
    }

    public function milestoneEdit($id)
    {
        $milestone = Milestone::find($id);
        $status = Projects::$status;

        return view('projects.milestoneEdit', compact('milestone', 'status'));
    }

    public function milestoneUpdate($id, Request $request)
    {
        $request->validate(
            [
                'title' => 'required',
                'status' => 'required',
                'cost' => 'required',
            ]
        );

        $milestone              = Milestone::find($id);
        $milestone->title       = $request->title;
        $milestone->status      = $request->status;
        $milestone->progress    = $request->progress;
        $milestone->cost        = $request->cost;
        $milestone->start_date  = $request->start_date;
        $milestone->due_date    = $request->due_date;
        $milestone->description = $request->description;
        $milestone->save();

        $settings = Utility::settings(Auth::user()->creatorId());

        if (isset($settings['milestonest_notificaation']) && $settings['milestonest_notificaation'] == 1) {
            // $msg = " Milestone status updated by  " . \Auth::user()->name . '.';
            $uArr = [
                'employee_name' => \Auth::user()->name
            ];
            Utility::send_slack_msg('milestone_status_update', $uArr);
        }

        if (isset($settings['telegram_milestonest_notificaation']) && $settings['telegram_milestonest_notificaation'] == 1) {
            // $msg = " Milestone status updated by " . \Auth::user()->name . '.';
            $uArr = [
                'employee_name' => \Auth::user()->name
            ];
            Utility::send_telegram_msg('milestone_status_update', $uArr);
        }

        $module = "Milestone Status Updated";
        $webhook = Utility::webhookSetting($module);
        if ($webhook) {
            $parameter = json_encode($milestone);

            // 1 parameter is URL , 2  (Data) parameter is data , 3 parameter is method
            $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);

            if ($status == true) {
                return redirect()->back()->with('success', __('Milestone status updated successfully.'));
            } else {
                return redirect()->back()->with('error', __('Milestone status update call failed.'));
            }
        }

        return redirect()->back()->with('success', __('Milestone updated successfully.'));
    }

    public function milestoneDestroy($id)
    {
        $milestone = Milestone::find($id);
        $milestone->delete();

        return redirect()->back()->with('success', __('Milestone successfully deleted.'));
    }

    public function milestoneShow($id)
    {
        $milestone = Milestone::find($id);

        return view('projects.milestoneShow', compact('milestone'));
    }

    public function fileUpload($id, Request $request)
    {
        $image_size = $request->file('file')->getSize();
        $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);
        $project = Projects::find($id);
        $userProject = Userprojects::where('project_id', '=', $project->id)->pluck('user_id')->toArray();
        if($result==1)
        {
            $request->validate(['file' => 'required']);

            $file_name = $request->file->getClientOriginalName();
            $file_path = $project->id . "_" . md5(time()) . "_" . $request->file->getClientOriginalName();
            // $request->file->storeAs('project_files', $file_path);
            $dir = 'project_files/';
            $path = Utility::upload_file($request, 'file', $file_path, $dir, []);

            if ($path['flag'] == 1) {
                $file = $path['url'];
            } else {
                return redirect()->back()->with('error', __($path['msg']));
            }


        $file = ProjectFile::create(
            [
                'project_id' => $project->id,
                'file_name' => !empty($file_name) ? $file_name : '',
                'file_path' => !empty($file_path) ? $file_path : '',
            ]
        );
        $return = [];
        $return['is_success'] = true;
        $return['download'] = route(
            'projects.file.download', [
                $project->id,
                $file->id,
            ]
        );
        $return['delete'] = route(
            'projects.file.delete', [
                $project->id,
                $file->id,
            ]
        );

        ActivityLog::create(
            [
                'user_id' => Auth::user()->creatorId(),
                'project_id' => $project->id,
                'log_type' => 'Upload File',
                'remark' => json_encode(['file_name' => !empty($file_name) ? $file_name : '']),
            ]
        );

        $projectArr = [
            'project_id' => $project->id,
            'name' => $project->name,
            'updated_by' => Auth::user()->id,
        ];

        foreach (array_merge($userProject, [$project->client]) as $u) {
            Utility::sendNotification('upload_file', $u, $projectArr);
        }
        return response()->json($return);
    }
    else
    {
        $return = [];
        $return['is_success'] = true;
        $return['status'] = 1;
        $return['message'] =  __('Project Add Successfully'). ((isset($result) && $result!=1) ? '<br> <span class="text-danger">' . $result . '</span>' : '');
        return response()->json($return);
    }
    }

    public function fileDownload($id, $file_id)
    {
        $project = Projects::find($id);
        $file = ProjectFile::find($file_id);
        if ($file) {
            $logo = Utility::get_file('project_files/');

            $settings = Utility::getStorageSetting();
            try
            {
                if ($settings['storage_setting'] == 'local') {
                    $file_path = storage_path('project_files/' . $file->file_path);
                } else {
                    $file_path = $logo . $file->file_path;
                }

                $filename = $file->file_name;

                return \Response::download(
                    $file_path, $filename, [
                        'Content-Length: ' . filesize($file_path),
                    ]
                );
            } catch (\Exception $e) {
                return redirect()->back()->with('error', __("File Not Exists."));
            }

        } else {
            return redirect()->back()->with('error', __('File type must be match with Storage setting.'));
        }
    }

    public function fileDelete($id, $file_id)
    {
        $project = Projects::find($id);
        $file = ProjectFile::find($file_id);
        if ($file) {
            $path = storage_path('project_files/' . $file->file_path);

            $file_path = $path;
            $result = Utility::changeStorageLimit(\Auth::user()->creatorId(), $file_path);

            if (file_exists($path)) {
                \File::delete($path);
            }
            $file->delete();

            return response()->json(['is_success' => true], 200);
        } else {
            return response()->json(
                [
                    'is_success' => false,
                    'error' => __('File is not exist.'),
                ], 200
            );
        }
    }

    public function taskBoard($project_id)
    {
        $user = Auth::user();
        $project = Projects::where('id', $project_id)->first();

        if (!empty($project) && $project->created_by == Auth::user()->creatorId()) {
            if ($user->type != 'company') {
                $arrProjectUsers = $project->project_user()->pluck('user_id')->toArray();
                array_push($arrProjectUsers, $project->client);

                if (!in_array($user->id, $arrProjectUsers)) {
                    return redirect()->back()->with('error', __('Permission denied.'));
                }
            }

            $stages      = Projectstages::where('created_by', '=', Auth::user()->creatorId())->orderBy('order', 'ASC')->get();

            foreach($stages as $stage)
            {
               $tasks =   Task::where('stage', $stage->id)
                    ->where('project_id', $project_id)
                    ->orderBy('order')
                    ->get();
                $stage->tasks = $tasks;
            }

            $permissions = $project->client_project_permission();
            $perArr = (!empty($permissions) ? explode(',', $permissions->permissions) : []);

            return view('projects.taskboard', compact('project', 'stages', 'perArr'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function taskCreate($project_id)
    {
        $setting    = Utility::settings();
        $project    = Projects::where('created_by', '=', Auth::user()->creatorId())->where('projects.id', '=', $project_id)->first();
        $projects   = Projects::where('created_by', '=', Auth::user()->creatorId())->get()->pluck('name', 'id');
        $milestones = Milestone::where('project_id', '=', $project->id)->get()->pluck('title', 'id');
        $priority   = Projects::$priority;
        $usersArr   = Userprojects::where('project_id', '=', $project_id)->get();
        $users      = array();

        foreach ($usersArr as $user) {
            $users[$user->project_assign_user->id] = ($user->project_assign_user->name . ' - ' . $user->project_assign_user->email);
        }

        return view('projects.taskCreate', compact('project', 'projects', 'priority', 'users', 'milestones', 'setting'));
    }

    public function taskStore(Request $request, $projec_id)
    {
        Utility::googleCalendarConfig();
        // $setting = Utility::settings();
        // config([
        //     'google-calendar.default_auth_profile' => 'service_account',
        //     'google-calendar.auth_profiles.service_account.credentials_json' => storage_path('googlecalender/'. $setting['google_calender_json_file'] ),
        //     'google-calendar.auth_profiles.oauth.credentials_json' => storage_path('app/google-calendar/service-account-credentials.json'),
        //     'google-calendar.auth_profiles.oauth.token_json' => storage_path('app/google-calendar/service-account-credentials.json'),
        //     'google-calendar.calendar_id' => isset($setting['google_clender_id']) ? $setting['google_clender_id'] : '',
        //     'google-calendar.user_to_impersonate' => '',

        // ]);
        if (Auth::user()->type == 'company') {
            $validator = Validator::make(
                $request->all(), [
                    'title' => 'required',
                    'priority' => 'required',
                    'assign_to' => 'required',
                    'due_date' => 'required',
                    'start_date' => 'required',
                    'hours' => 'required|numeric|max:60',
                    'description' => 'required'
                ]
            );
        } else {
            $validator = Validator::make(
                $request->all(), [
                    'title' => 'required',
                    'priority' => 'required',
                    'due_date' => 'required',
                    'start_date' => 'required',
                    'hours' => 'required|numeric|max:60',
                    'description' => 'required',
                ]
            );
        }
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();

            return redirect()->route('project.taskboard', [$projec_id])->with('error', $messages->first());
        }

        $usr = Auth::user();
        $userProject = Userprojects::where('project_id', '=', $projec_id)->pluck('user_id')->toArray();
        $project = Projects::where('created_by', '=', Auth::user()->creatorId())->where('projects.id', '=', $projec_id)->first();

        if ($project) {
            $post = $request->all();
            if ($usr->type != 'company') {
                $post['assign_to'] = $usr->id;
            }
            $post['project_id'] = $projec_id;
            $post['stage'] = Projectstages::where('created_by', '=', $usr->creatorId())->first()->id;
            $task = Task::create($post);

            $task = Task::find($task->id);

            if ($request->get('is_check') == '1') {

                $type = 'task';
                Utility::addCalendarData($request, $type);
            }

            ActivityLog::create(
                [
                    'user_id'    => $usr->creatorId(),
                    'project_id' => $projec_id,
                    'log_type'   => 'Create Task',
                    'remark'     => json_encode(['title' => $task->title]),
                ]
            );

            $projectArr = [
                'project_id' => $project->id,
                'name'       => $project->name,
                'updated_by' => $usr->id,
            ];

            $pArr = [
                'project_name'   => $project->name,
                'project_label'  => $project->label()->name,
                'project_status' => Projects::$project_status[$project->status],
                'task_name'      => $task->title,
                'task_priority'  => ucfirst($task->priority),
                'task_status'    => ucfirst($task->status),
            ];

            $settings = Utility::settings(Auth::user()->creatorId());
            if (isset($settings['task_notificaation']) && $settings['task_notificaation'] == 1) {

                $uArr = [
                    'employee_name' => \Auth::user()->name,
                    'project_name'  => $project->name,
                    'task_name'     => $request->title,
                ];

                Utility::send_slack_msg('new_task', $uArr);
            }

            if (isset($settings['telegram_task_notificaation']) && $settings['telegram_task_notificaation'] == 1) {
                $uArr = [
                    'employee_name' => \Auth::user()->name,
                    'project_name'  => $project->name,
                    'task_name'     => $request->title,
                ];
                Utility::send_telegram_msg('new_task', $uArr);
            }

            foreach (array_merge($userProject, [$project->client]) as $u) {
                Utility::sendNotification('create_task', $u, $projectArr);
                Utility::sendEmailTemplate('Task Created', $u, $pArr);
            }

            $module = "New Task";
            $webhook = Utility::webhookSetting($module);
            if ($webhook) {
                $parameter = json_encode($task);

                // 1 parameter is URL , 2  (Data) parameter is data , 3 parameter is method
                $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);

                if ($status == true) {
                    return redirect()->back()->with('success', __('Taks successfully created.'));
                } else {
                    return redirect()->back()->with('error', __('Task call failed.'));
                }
            }

            //first off, set up all my post data
            // if(is_array($_POST)){ foreach ($_POST as $key => $value) { ${$key} = $value; } }

            // now all my  post data is available as PHP vars
            //(matching my html form input names)
            // <input name=first_name
            // then ->becomes  $_POST['first_name']
            // then ->becomes var $first_name;

            // now rename and assign vars
            // $_ZAP_ARRAY = array(
            //     "title" => $_POST['title'],
            //     "priority" => $_POST['priority'],
            //     "start_date" => $_POST['start_date'],
            //     "due_date" => $_POST['due_date'],
            //     "hours" => $_POST['hours'],
            //     "milestone_id" => $_POST['milestone_id'],
            //     "assign_to" => $_POST['assign_to'],
            //     "description" => $_POST['description'],
            // );

            // stuff it into a query
            // $_ZAP_ARRAY = http_build_query($_ZAP_ARRAY );

            // get my zap URL
            // $ZAPIER_HOOK_URL = "https://hooks.zapier.com/hooks/catch/16085540/31s0ol3/";
            // $ZAPIER_HOOK_URL = "https://hooks.zapier.com/hooks/catch/16085540/31ser7t/";

            // curl my data into the zap
            // $ch = curl_init( $ZAPIER_HOOK_URL);
            // curl_setopt( $ch, CURLOPT_POST, 1);
            // curl_setopt( $ch, CURLOPT_POSTFIELDS, $_ZAP_ARRAY);
            // curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
            // curl_setopt( $ch, CURLOPT_HEADER, 0);
            // curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1);

            // $response = curl_exec( $ch );

            return redirect()->route('project.taskboard', [$projec_id])->with('success', __('Task successfully created.'));
        } else {
            return redirect()->route('project.taskboard', [$projec_id])->with('error', __('You can \'t Add Task.'));
        }
    }

    public function get_event_data(Request $request)
    {
        $arrayJson = [];
        if ($request->get('calender_type') == 'goggle_calender') {
            $type = 'task';
            $arrayJson = Utility::getCalendarData($type);
        } else {
            $data = Task::get();

            foreach ($data as $val) {

                $end_date = date_create($val->end_date);
                date_add($end_date, date_interval_create_from_date_string("1 days"));
                $arrayJson[] = [
                    "id" => $val->id,
                    "title" => $val->title,
                    "start" => $val->start_date,
                    "end" => date_format($end_date, "Y-m-d H:i:s"),
                    "className" => $val->color,
                    //    "textColor" => '#FFF',
                    "allDay" => true,
                ];
            }
        }
        return $arrayJson;
    }

    public function showTaskBoard()
    {
        $bug = Bug::with('task_user')->find($id); // Replace $id with the actual bug ID.
        return view('taskboard', compact('bug'));
    }

    public function taskEdit($task_id)
    {
        $task       = Task::find($task_id);
        $project    = Projects::where('created_by', '=', Auth::user()->creatorId())->where('projects.id', '=', $task->project_id)->first();
        $projects   = Projects::where('created_by', '=', Auth::user()->creatorId())->get()->pluck('name', 'id');
        $usersArr   = Userprojects::where('project_id', '=', $task->project_id)->get();
        $priority   = Projects::$priority;
        $milestones = Milestone::where('project_id', '=', $project->id)->get()->pluck('title', 'id');
        $users = array();

        foreach ($usersArr as $user) {
            $users[$user->project_assign_user->id] = ($user->project_assign_user->name . ' - ' . $user->project_assign_user->email);
        }

        return view('projects.taskEdit', compact('project', 'projects', 'users', 'task', 'priority', 'milestones'));
    }

    public function taskUpdate(Request $request, $task_id)
    {
        if (Auth::user()->type == 'company') {
            $validator = \Validator::make(
                $request->all(), [
                    'title' => 'required',
                    'priority' => 'required',
                    'assign_to' => 'required',
                    'due_date' => 'required',
                    'start_date' => 'required',
                    'due_date' => 'required',
                    'milestone_id' => 'required',
                    'hours' => 'required',
                    'description' => 'required',
                ]
            );
        }

        $task = Task::find($task_id);

        $project = Projects::where('created_by', '=', Auth::user()->creatorId())->where('projects.id', '=', $task->project_id)->first();
        if ($project) {
            $post = $request->all();
            $post['project_id'] = $task->project_id;
            $task->update($post);

            return redirect()->route(
                'project.taskboard', [$task->project_id]
            )->with('success', __('Task Updated Successfully!'));
        } else {
            return redirect()->route(
                'project.taskboard', [$task->project_id]
            )->with('error', __('You can \'t Edit Task!'));
        }
    }

    public function taskDestroy($task_id)
    {
        $task = Task::find($task_id);
        $project = Projects::find($task->project_id);
        if ($project->created_by == Auth::user()->creatorId()) {
            $task->delete();

            return redirect()->route(
                'project.taskboard', [$task->project_id]
            )->with('success', __('Task successfully deleted'));
        } else {
            return redirect()->route(
                'project.taskboard', [$task->project_id]
            )->with('error', __('You can\'t Delete Task.'));
        }
    }

    public function taskOrderUpdate(Request $request, $slug, $projectID)
    {
        if (isset($request->sort)) {
            foreach ($request->sort as $index => $taskID) {
                echo $index . "-" . $taskID;
                $task = Task::find($taskID);
                $task->order = $index;
                $task->save();
            }
        }

        if ($request->new_status != $request->old_status) {
            $task = Task::find($request->id);
            $task->status = $request->new_status;
            $task->save();

            if (isset($request->client_id) && !empty($request->client_id)) {
                $client = Client::find($request->client_id);
                $name = $client->name . " <b>(" . __('Client') . ")</b>";
                $id = 0;
            } else {
                $name = Auth::user()->name;
                $id = Auth::user()->creatorId();
            }

            ActivityLog::create(
                [
                    'user_id' => $id,
                    'project_id' => $projectID,
                    'log_type' => 'Move',
                    'remark' => json_encode(
                        [
                            'title' => $task->title,
                            'old_status' => ucwords($request->old_status),
                            'new_status' => ucwords($request->new_status),
                        ]
                    ),
                ]
            );

            return $task->toJson();
        }
    }

    public function order(Request $request)
    {
        $post = $request->all();
        $task = Task::find($post['task_id']);
        $stage = Projectstages::find($post['stage_id']);
        $userProject = Userprojects::where('project_id', '=', $task->project_id)->pluck('user_id')->toArray();
        $project = Projects::where('id', '=', $task->project_id)->first();

        if (!empty($stage)) {
            $task->stage = $post['stage_id'];
            $task->status = $post['new_status'];
            $task->save();
        }

        foreach ($post['order'] as $key => $item) {
            $task_order = Task::find($item);
            $task_order->order = $key;
            $task_order->stage = $post['stage_id'];
            $task_order->save();
        }
        return response()->json(['status'=>1, 'message'=>'Order Change Successfully!']);

        $projectArr = [
            'project_id'   => $task->project_id,
            'project_name' => $project->name,
            'task_id'      => $task->id,
            'name'         => $task->title,
            'updated_by'   => Auth::user()->id,
            'old_status'   => ucwords($request->old_status),
            'new_status'   => ucwords($request->new_status),
        ];

        $pArr = [
            'project_name' => $project->name,
            'project_label' => $project->label()->name,
            'project_status' => Projects::$project_status[$project->status],
            'task_name' => $task->title,
            'task_priority' => ucfirst($task->priority),
            'task_status' => ucfirst($task->status),
            'task_old_stage' => ucwords($request->old_status),
            'task_new_stage' => ucwords($request->new_status),
        ];

        $settings = Utility::settings(Auth::user()->creatorId());
        if (isset($settings['taskmove_notificaation']) && $settings['taskmove_notificaation'] == 1) {

            $uArr = [
                'task_name'      => $task->title,
                'task_old_stage' => $request->old_status,
                'task_new_stage' => $request->new_status,
            ];

            Utility::send_slack_msg('task_move', $uArr);
        }
        if (isset($settings['telegram_taskmove_notificaation']) && $settings['telegram_taskmove_notificaation'] == 1) {

            $uArr = [
                'task_name'      => $task->title,
                'task_old_stage' => $request->old_status,
                'task_new_stage' => $request->new_status,
            ];

            Utility::send_telegram_msg('task_move', $uArr);
        }

        foreach (array_merge($userProject, [$project->client]) as $u) {
            Utility::sendNotification('move_task', $u, $projectArr);
            Utility::sendEmailTemplate('Task Moved', $u, $pArr);
        }

        $module = "Task Moved";
        $webhook = Utility::webhookSetting($module);
        if ($webhook) {
            $parameter = json_encode($task);

            // 1 parameter is URL , 2  (Data) parameter is data , 3 parameter is method
            $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);

            if ($status == true) {
                return redirect()->back()->with('success', __('Task Moved successfully created.'));
            } else {
                return redirect()->back()->with('error', __('Task Moved call failed.'));
            }
        }

    }

    public function taskShow($task_id, $client_id = '')
    {
        $task    = Task::find($task_id);
        $project = Projects::find($task->project_id);

        $permissions = $project->client_project_permission();
        $perArr = (!empty($permissions) ? explode(',', $permissions->permissions) : []);
        return view('projects.taskShow', compact('task', 'perArr'));
    }

    public function commentStore(Request $request, $project_id, $task_id)
    {
        $task = Task::find($task_id);
        $post = [];
        $post['task_id']    = $task_id;
        $post['comment']    = $request->comment;
        $post['created_by'] = Auth::user()->authId();
        $post['user_type']  = Auth::user()->type;

        $comment = Comment::create($post);

        $comment->deleteUrl = route('comment.destroy', [$comment->id]);

        $settings = Utility::settings(Auth::user()->creatorId());
        if (isset($settings['taskcom_notificaation']) && $settings['taskcom_notificaation'] == 1) {
            $uArr = [
                'task_name' => $task->title,
            ];

            Utility::send_slack_msg('task_comment', $uArr);
        }
        if (isset($settings['telegram_taskcom_notificaation']) && $settings['telegram_taskcom_notificaation'] == 1) {
            // $msg = "comment added in " . $task->title . ".";
            $uArr = [
                'task_name' => $task->title,
            ];

            Utility::send_telegram_msg('task_comment', $uArr);
        }

        $module = "New Task Comment";
        $webhook = Utility::webhookSetting($module);
        if ($webhook) {
            $parameter = json_encode($comment);

            // 1 parameter is URL , 2  (Data) parameter is data , 3 parameter is method
            $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);

            if ($status == true) {
                return redirect()->back()->with('success', __('New Task Comment successfully created.'));
            } else {
                return redirect()->back()->with('error', __('New Task Comment call failed.'));
            }
        }

        return $comment->toJson();
    }

    public function commentDestroy($comment_id)
    {
        $comment = Comment::find($comment_id);
        $comment->delete();

        return "true";
    }

    public function commentStoreFile(Request $request, $task_id)
    {
        $file_size = $request->file->getSize();
        $file_name = $request->file->getClientOriginalName();
        $fileName = $task_id . time() . "_" . $request->file->getClientOriginalName();
        $settings = Utility::getStorageSetting();
        // $url = '';
        $dir = 'tasks/';
        $path = Utility::upload_file($request, 'file', $fileName, $dir, []);

        if ($path['flag'] == 1) {
            $url = $path['url'];
        } else {
            return redirect()->route('project.taskboard', \Auth::user()->id)->with('error', __($path['msg']));
        }

        $post['task_id']   = $task_id;
        $post['file']      = $fileName;
        $post['name']      = $request->file->getClientOriginalName();
        $post['extension'] = "." . $request->file->getClientOriginalExtension();
        $post['file_size'] = round(($file_size / 1024) / 1024, 2) . ' MB';

        // $post['file_size']  = $request->file->getSize();
        $post['created_by'] = Auth::user()->authId();
        $post['user_type']  = Auth::user()->type;

        $TaskFile = TaskFile::create($post);
        $TaskFile->deleteUrl = route('comment.file.destroy', [$TaskFile->id]);
        return $TaskFile->toJson();
    }

    public function commentDestroyFile(Request $request, $file_id)
    {
        $commentFile = TaskFile::find($file_id);
        $path = storage_path('tasks/' . $commentFile->file);
        if (file_exists($path)) {
            \File::delete($path);
        }
        $commentFile->delete();

        return "true";
    }

    public function checkListStore(Request $request, $task_id)
    {
        $request->validate(
            ['name' => 'required']
        );
        $post['task_id'] = $task_id;
        $post['name'] = $request->name;
        $post['created_by'] = Auth::user()->authId();
        $CheckList = CheckList::create($post);
        $CheckList->deleteUrl = route(
            'task.checklist.destroy', [
                $CheckList->task_id,
                $CheckList->id,
            ]
        );
        $CheckList->updateUrl = route(
            'task.checklist.update', [
                $CheckList->task_id,
                $CheckList->id,
            ]
        );

        return $CheckList->toJson();
    }

    public function checklistDestroy(Request $request, $task_id, $checklist_id)
    {
        $checklist = CheckList::find($checklist_id);
        $checklist->delete();

        return "true";
    }

    public function checklistUpdate($task_id, $checklist_id)
    {
        $checkList = CheckList::find($checklist_id);
        if ($checkList->status == 0) {
            $checkList->status = 1;
        } else {
            $checkList->status = 0;
        }
        $checkList->save();

        return $checkList->toJson();
    }

    public function clientPermission($project_id, $client_id)
    {
        $client = User::find($client_id);
        $project = Projects::find($project_id);
        $selected = $client->clientPermission($project->id);
        if ($selected) {
            $selected = explode(',', $selected->permissions);
        } else {
            $selected = [];
        }
        $permissions = Projects::$permission;

        return view('clients.create', compact('permissions', 'project_id', 'client_id', 'selected'));
    }

    public function storeClientPermission(request $request, $project_id, $client_id)
    {
        $this->validate(
            $request, [
                'permissions' => 'required',
            ]
        );

        $project = Projects::find($project_id);
        if ($project->created_by == Auth::user()->creatorId()) {
            $client = User::find($client_id);
            $permissions = $client->clientPermission($project->id);
            if ($permissions) {
                $permissions->permissions = implode(',', $request->permissions);
                $permissions->save();
            } else {
                ClientPermission::create(
                    [
                        'client_id' => $client->id,
                        'project_id' => $project->id,
                        'permissions' => implode(',', $request->permissions),
                    ]
                );
            }

            return redirect()->back()->with('success', __('Permissions successfully updated.'))->with('status', 'clients');
        } else {
            return redirect()->back()->with('error', __('Permission denied.'))->with('status', 'clients');
        }
    }

    public function getSearchJson(Request $request)
    {
        $html = '';
        $usr = Auth::user();
        $type = $usr->type;
        $search = $request->keyword;

        if (!empty($search)) {
            if ($type == 'client') {
                $objProject = Projects::select(
                    [
                        'projects.id',
                        'projects.name',
                    ]
                )->where('projects.client', '=', Auth::user()->id)->where('projects.created_by', '=', $usr->creatorId())->where('projects.name', 'LIKE', $search . "%")->get();

                $html .= '<li>
                            <span class="list-link">
                                <i class="fas fa-search"></i>' . __('Projects') . '
                            </span>
                        </li>';

                if ($objProject->count() > 0) {
                    foreach ($objProject as $project) {
                        $html .= '<li>
                            <a class="list-link pl-4" href="' . route('projects.show', $project->id) . '">
                                <span>' . $project->name . '</span>
                            </a>
                        </li>';
                    }
                } else {
                    $html .= '<li>
                                <a class="list-link pl-4" href="#">
                                    <span>' . __('No Projects Found.') . '</span>
                                </a>
                            </li>';
                }

                $objTask = Task::select(
                    [
                        'tasks.project_id',
                        'tasks.title',
                    ]
                )->join('projects', 'tasks.project_id', '=', 'projects.id')->where('projects.client', '=', $usr->id)->where('projects.created_by', '=', $usr->creatorId())->where('tasks.title', 'LIKE', $search . "%")->get();

                $html .= '<li>
                            <span class="list-link">
                                <i class="fas fa-search"></i>' . __('Tasks') . '
                            </span>
                        </li>';

                if ($objTask->count() > 0) {
                    foreach ($objTask as $task) {
                        $html .= '<li>
                            <a class="list-link pl-4" href="' . route('project.taskboard', [$task->project_id]) . '">
                                <span>' . $task->title . '</span>
                            </a>
                        </li>';
                    }
                } else {
                    $html .= '<li>
                                <a class="list-link pl-4" href="#">
                                    <span>' . __('No Tasks Found.') . '</span>
                                </a>
                            </li>';
                }
            } else {
                $objProject = Projects::select(
                    [
                        'projects.id',
                        'projects.name',
                    ]
                )->join('userprojects', 'userprojects.project_id', '=', 'projects.id')->where('userprojects.user_id', '=', $usr->id)->where('projects.created_by', '=', $usr->creatorId())->where('projects.name', 'LIKE', $search . "%")->get();

                $html .= '<li>
                            <span class="list-link">
                                <i class="fas fa-search"></i>' . __('Projects') . '
                            </span>
                        </li>';

                if ($objProject->count() > 0) {
                    foreach ($objProject as $project) {
                        $html .= '<li>
                                    <a class="list-link pl-4" href="' . route('projects.show', [$project->id]) . '">
                                        <span>' . $project->name . '</span>
                                    </a>
                                </li>';
                    }
                } else {
                    $html .= '<li>
                                <a class="list-link pl-4" href="#">
                                    <span>' . __('No Projects Found.') . '</span>
                                </a>
                            </li>';
                }

                $objTask = Task::select(
                    [
                        'tasks.project_id',
                        'tasks.title',
                    ]
                )->join('projects', 'tasks.project_id', '=', 'projects.id')->join('userprojects', 'userprojects.project_id', '=', 'projects.id')->where('userprojects.user_id', '=', $usr->id)->where('projects.created_by', '=', $usr->creatorId())->where('tasks.title', 'LIKE', $search . "%")->get();

                $html .= '<li>
                            <span class="list-link">
                                <i class="fas fa-search"></i>' . __('Tasks') . '
                            </span>
                        </li>';

                if ($objTask->count() > 0) {
                    foreach ($objTask as $task) {
                        $html .= '<li>
                            <a class="list-link pl-4" href="' . route('project.taskboard', [$task->project_id]) . '">
                                <span>' . $task->title . '</span>
                            </a>
                        </li>';
                    }
                } else {
                    $html .= '<li>
                                <a class="list-link pl-4" href="#">
                                    <span>' . __('No Tasks Found.') . '</span>
                                </a>
                            </li>';
                }
            }
        } else {
            $html .= '<li>
                        <a class="list-link pl-4" href="#">
                        <i class="fas fa-search"></i>
                            <span>' . __('Type and search By Project & Tasks.') . '</span>
                        </a>
                      </li>';
        }

        print_r($html);
    }

    public function timeSheetCreate()
    {
        if (Auth::user()->can('create timesheet')) {
            $projects = Projects::where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
            $projects->prepend('Select Project', '');

            return view('projects.timesheetCreate', compact('projects'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function timeSheetStore(Request $request)
    {
        if (Auth::user()->can('create timesheet')) {
            $validator = Validator::make(
                $request->all(), [
                    'project_id' => 'required',
                    'task_id'    => 'required',
                    'date'       => 'required',
                    'time'       => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $timeSheet             = new Timesheet();
            $timeSheet->project_id = $request->project_id;
            $timeSheet->task_id    = $request->task_id;
            $timeSheet->date       = $request->date;
            $timeSheet->time       = $request->time;
            $timeSheet->remark     = $request->remark;
            $timeSheet->user_id    = Auth::user()->id;
            $timeSheet->save();

            return redirect()->route('task.timesheetRecord')->with('success', __('Task timesheet successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function timeSheet()
    {
        if (Auth::user()->can('manage timesheet')) {
            $user = Auth::user();
            $project_ids = $user->projects->pluck('id')->toArray();

            if ($user->type == 'company') {
                $timeSheets = Timesheet::whereIn('project_id', $project_ids)->with('task', 'user', 'project')->get();
            } elseif ($user->type == 'client') {
                $client_project = Projects::where('client', '=', $user->id)->pluck('id')->toArray();
                $timeSheets = Timesheet::whereIn('project_id', $client_project)->with('task', 'user', 'project')->get();
            } else {
                $timeSheets = Timesheet::whereIn('project_id', $project_ids)->where('user_id', '=', $user->id)->with('task', 'user', 'project')->get();
            }

            return view('projects.timeSheet', compact('timeSheets'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function timeSheetEdit($timeSheet_id)
    {
        if (Auth::user()->can('edit timesheet')) {
            $projects = Auth::user()->projects->pluck('name', 'id')->prepend('Please Select Project', '');
            $timeSheet = Timesheet::find($timeSheet_id);

            return view('projects.timesheetEdit', compact('timeSheet', 'projects'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function timeSheetUpdate(Request $request, $timeSheet_id)
    {
        if (Auth::user()->can('edit timesheet')) {
            $validator = Validator::make(
                $request->all(), [
                    'project_id' => 'required',
                    'task_id' => 'required',
                    'date' => 'required',
                    'time' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $timeSheet             = Timesheet::find($timeSheet_id);
            $timeSheet->project_id = $request->project_id;
            $timeSheet->task_id    = $request->task_id;
            $timeSheet->date       = $request->date;
            $timeSheet->time       = $request->time;
            $timeSheet->remark     = $request->remark;
            $timeSheet->save();

            return redirect()->route('task.timesheetRecord')->with('success', __('Task timesheet successfully updated.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function timeSheetDestroy($timeSheet_id)
    {
        if (Auth::user()->can('delete timesheet')) {
            $timeSheet = Timesheet::find($timeSheet_id);
            $timeSheet->delete();

            return redirect()->route('task.timesheetRecord')->with('success', __('Task timesheet successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function projectTask(Request $request)
    {
        $task = new Task();
        if ($request->project_id) {
            $task = $task->where('project_id', '=', $request->project_id);
        }
        $task = $task->get()->pluck('title', 'id');

        return response()->json($task);
    }

    public function bug($project_id)
    {
        $user = Auth::user();
        if ($user->can('manage bug report')) {
            $project = Projects::find($project_id);
            if (!empty($project) && $project->created_by == Auth::user()->creatorId()) {
                if ($user->type != 'company') {
                    $arrProjectUsers = $project->project_user()->pluck('user_id')->toArray();
                    array_push($arrProjectUsers, $project->client);

                    if (!in_array($user->id, $arrProjectUsers)) {
                        return redirect()->back()->with('error', __('Permission denied.'));
                    }
                }

                if ($user->type == 'company' || $user->type == 'client') {
                    $bugs = Bug::with('bug_status','createdBy', 'assignTo')->where('project_id', '=', $project_id)->get();
                } else {
                    $bugs = Bug::with('bug_status','createdBy', 'assignTo')->where('assign_to', '=', $user->id)->where('project_id', '=', $project_id)->get();
                }

                return view('projects.bug', compact('project', 'bugs'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function bugCreate($project_id)
    {
        if (Auth::user()->can('create bug report')) {
            $priority = Bug::$priority;
            $status = BugStatus::where('created_by', '=', Auth::user()->creatorId())->get()->pluck('title', 'id');
            $project_user = Userprojects::where('project_id', $project_id)->get();
            $users = array();
            foreach ($project_user as $user) {
                $user = $user->project_users->first();
                $users[$user['id']] = $user['name'];
            }

            return view('projects.bugCreate', compact('status', 'project_id', 'priority', 'users'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }

    }

    public function bugNumber()
    {
        $latest = Bug::where('created_by', '=', Auth::user()->creatorId())->latest()->first();
        if (!$latest) {
            return 1;
        }

        return $latest->bug_id + 1;
    }

    public function bugStore(Request $request, $project_id)
    {
        if (Auth::user()->can('create bug report')) {
            $validator = Validator::make(
                $request->all(), [

                    'title'      => 'required',
                    'priority'   => 'required',
                    'status'     => 'required',
                    'assign_to'  => 'required',
                    'start_date' => 'required',
                    'due_date'   => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->route('task.bug', $project_id)->with('error', $messages->first());
            }

            $usr = Auth::user();
            $userProject = Userprojects::where('project_id', '=', $project_id)->pluck('user_id')->toArray();
            $project = Projects::where('id', '=', $project_id)->first();

            $bug              = new Bug();
            $bug->bug_id      = $this->bugNumber();
            $bug->project_id  = $project_id;
            $bug->title       = $request->title;
            $bug->priority    = $request->priority;
            $bug->start_date  = $request->start_date;
            $bug->due_date    = $request->due_date;
            $bug->description = $request->description;
            $bug->status      = $request->status;
            $bug->assign_to   = $request->assign_to;
            $bug->created_by  = Auth::user()->creatorId();
            $bug->save();

            ActivityLog::create(
                [
                    'user_id' => $usr->id,
                    'project_id' => $project_id,
                    'log_type' => 'Create Bug',
                    'remark' => json_encode(['title' => $bug->title]),
                ]
            );

            $projectArr = [
                'project_id' => $project_id,
                'name' => $project->name,
                'updated_by' => $usr->id,
            ];

            foreach (array_merge($userProject, [$project->client]) as $u) {
                Utility::sendNotification('create_bug', $u, $projectArr);
            }

            return redirect()->back()->with('success', __('Bug successfully created.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function bugEdit($project_id, $bug_id)
    {
        if (Auth::user()->can('edit bug report')) {
            $bug = Bug::find($bug_id);
            $priority = Bug::$priority;
            $status = BugStatus::where('created_by', '=', Auth::user()->creatorId())->get()->pluck('title', 'id');
            $project_user = Userprojects::where('project_id', $project_id)->get();
            $users = array();
            foreach ($project_user as $user) {
                $user = $user->project_users->first();
                $users[$user['id']] = $user['name'];
            }

            return view('projects.bugEdit', compact('status', 'project_id', 'priority', 'users', 'bug'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function bugUpdate(Request $request, $project_id, $bug_id)
    {
        if (Auth::user()->can('edit bug report')) {
            $validator = Validator::make(
                $request->all(), [
                    'title' => 'required',
                    'priority' => 'required',
                    'status' => 'required',
                    'assign_to' => 'required',
                    'start_date' => 'required',
                    'due_date' => 'required',
                ]
            );
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->route('task.bug', $project_id)->with('error', $messages->first());
            }
            $bug = Bug::find($bug_id);
            $bug->title       = $request->title;
            $bug->priority    = $request->priority;
            $bug->start_date  = $request->start_date;
            $bug->due_date    = $request->due_date;
            $bug->description = $request->description;
            $bug->status      = $request->status;
            $bug->assign_to   = $request->assign_to;
            $bug->save();

            return redirect()->route('task.bug', $project_id)->with('success', __('Bug Updated successfully.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function bugDestroy($project_id, $bug_id)
    {
        if (Auth::user()->can('delete bug report')) {
            $bug = Bug::find($bug_id);
            $bug->delete();

            return redirect()->back()->with('success', __('Bug successfully deleted.'));
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function bugKanban($project_id)
    {
        $user = Auth::user();
        if ($user->can('move bug report')) {
            $project = Projects::find($project_id);
            if (!empty($project) && $project->created_by == $user->creatorId()) {
                if ($user->type != 'company') {
                    $arrProjectUsers = $project->project_user()->pluck('user_id')->toArray();
                    array_push($arrProjectUsers, $project->client);

                    if (!in_array($user->id, $arrProjectUsers)) {
                        return redirect()->back()->with('error', __('Permission denied.'));
                    }
                }

                if ($user->type == 'company' || $user->type == 'client') {
                    $bugStatus = BugStatus::where('created_by', '=', Auth::user()->creatorId())->orderBy('order', 'ASC')->get();
                } else {
                    $bugStatus = BugStatus::where('created_by', '=', Auth::user()->creatorId())->orderBy('order', 'ASC')->get();

                }

                return view('projects.bugKanban', compact('project', 'bugStatus'));
            } else {
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function bugKanbanOrder(Request $request)
    {
        if (Auth::user()->can('move bug report')) {
            $post = $request->all();
            $bug = Bug::find($post['bug_id']);
            $status = BugStatus::find($post['status_id']);

            if (!empty($status)) {
                $bug->status = $post['status_id'];
                $bug->save();
            }

            foreach ($post['order'] as $key => $item) {
                $bug_order = Bug::find($item);
                $bug_order->order = $key;
                $bug_order->status = $post['status_id'];
                $bug_order->save();
            }
        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function bugShow($project_id, $bug_id)
    {
        $bug = Bug::find($bug_id);

        return view('projects.bugShow', compact('bug'));
    }

    public function bugCommentStore(Request $request, $project_id, $bug_id)
    {
        $post               = [];
        $post['bug_id']     = $bug_id;
        $post['comment']    = $request->comment;
        $post['created_by'] = Auth::user()->authId();
        $post['user_type']  = Auth::user()->type;
        $comment            = BugComment::create($post);
        $comment->deleteUrl = route('bug.comment.destroy', [$comment->id]);

        return $comment->toJson();
    }

    public function bugCommentDestroy($comment_id)
    {
        $comment = BugComment::find($comment_id);
        $comment->delete();

        return "true";
    }

    public function bugCommentStoreFile(Request $request, $bug_id)
    {
        $file_size = $request->file->getSize();

        $request->validate(
            ['file' => 'required']
        );
        $fileName = $bug_id . time() . "_" . $request->file->getClientOriginalName();
        $dir = 'bugs/';
        $path = Utility::upload_file($request, 'file', $fileName, $dir, []);

        if ($path['flag'] == 1) {
            $url = $path['url'];
        } else {
            return redirect()->back()->with('error', __($path['msg']));
        }

        // $request->file->storeAs('bugs', $fileName);

        $post['bug_id']     = $bug_id;
        $post['file']       = $fileName;
        $post['name']       = $request->file->getClientOriginalName();
        $post['extension']  = "." . $request->file->getClientOriginalExtension();
        $post['file_size']  = round(($file_size / 1024) / 1024, 2) . ' MB';
        $post['created_by'] = Auth::user()->authId();
        $post['user_type']  = Auth::user()->type;

        $BugFile            = BugFile::create($post);
        $BugFile->deleteUrl = route('bug.comment.file.destroy', [$BugFile->id]);

        return $BugFile->toJson();
    }

    public function bugCommentDestroyFile(Request $request, $file_id)
    {
        $commentFile = BugFile::find($file_id);
        $path = storage_path('bugs/' . $commentFile->file);
        if (file_exists($path)) {
            \File::delete($path);
        }
        $commentFile->delete();

        return "true";
    }
    public function tracker($id)
    {
        $treckers = TimeTracker::where('project_id', $id)->get();
        return view('time_trackers.index', compact('treckers', 'id'));
    }

    public function getProjectChart($arrParam)
    {
        $arrDuration = [];
        if ($arrParam['duration'] && $arrParam['duration'] == 'week') {
            $previous_week = Utility::getFirstSeventhWeekDay(-1);
            foreach ($previous_week['datePeriod'] as $dateObject) {
                $arrDuration[$dateObject->format('Y-m-d')] = $dateObject->format('D');
            }
        }

        $arrTask = [
            'label' => [],
            'color' => [],
        ];

        foreach ($arrDuration as $date => $label) {
            $objProject = Task::select('status', DB::raw('count(*) as total'))->whereDate('updated_at', '=', $date)->groupBy('status');

            if (isset($arrParam['project_id'])) {
                $objProject->where('project_id', '=', $arrParam['project_id']);
            }
            if (isset($arrParam['workspace_id'])) {
                $objProject->whereIn(
                    'project_id', function ($query) use ($arrParam) {
                        $query->select('id')->from('projects')->where('workspace', '=', $arrParam['workspace_id']);
                    }
                );
            }
            $data = $objProject->pluck('total', 'status')->all();
            $arrTask['label'][] = __($label);
        }

        return $arrTask;
    }

    public function copyproject($id)
    {
        if (Auth::user()->can('duplicate project')) {
            $project = Projects::find($id);
            return view('projects.duplicate', compact('project'));
        } else {
            return response()->json(['error' => __('Permission denied.')], 401);
        }
    }

    public function copyprojectstore(Request $request, $id)
    {
        if (Auth::user()->can('duplicate project')) {
            $project = Projects::find($id);

            $duplicate                  = new Projects();
            $duplicate->name            = $project->name;
            $duplicate->price           = $project->price;
            $duplicate->start_date      = $project->start_date;
            $duplicate->due_date        = $project->due_date;
            $duplicate->client          = $project->client;
            $duplicate->label           = $project->label;
            $duplicate->copylinksetting = $project->copylinksetting;
            $duplicate->description     = $project->description;
            $duplicate->lead            = $project->lead;
            $duplicate->created_by      = Auth::user()->creatorId();
            $duplicate->save();

            if (isset($request->user) && in_array("user", $request->user)) {
                $users = Userprojects::where('project_id', $project->id)->get();
                foreach ($users as $user) {
                    $users = new Userprojects();
                    $users['user_id'] = $user->user_id;
                    $users['project_id'] = $duplicate->id;
                    $users->save();
                }
            } else {
                $objUser = Auth::user();
                $users = new Userprojects();
                $users['user_id'] = $objUser->id;
                $users['project_id'] = $duplicate->id;
                $users->save();
            }

            if (isset($request->task) && in_array("task", $request->task)) {
                $tasks = Task::where('project_id', $project->id)->get();
                foreach ($tasks as $task) {
                    $project_task                 = new Task();
                    $project_task['title']        = $task->title;
                    $project_task['priority']     = $task->priority;
                    $project_task['description']  = $task->description;
                    $project_task['project_id']   = $duplicate->id;
                    $project_task['start_date']   = $task->start_date;
                    $project_task['due_date']     = $task->due_date;
                    $project_task['milestone_id'] = $task->milestone_id;
                    $project_task['status']       = $task->status;
                    $project_task['assign_to']    = $task->assign_to;
                    $project_task['order']        = $task->order;
                    $project_task['stage']        = $task->stage;
                    $project_task['hours']        = $task->hours;
                    $project_task->save();

                    if (in_array("task_comment", $request->task)) {
                        $task_comments = Comment::where('task_id', $task->id)->get();
                        foreach ($task_comments as $task_comment) {
                            $comment               = new Comment();
                            $comment['comment']    = $task_comment->comment;
                            $comment['created_by'] = $task_comment->created_by;
                            $comment['task_id']    = $project_task->id;
                            $comment['user_type']  = $task_comment->user_type;
                            $comment->save();
                        }

                    }

                    if (in_array("checklist", $request->task)) {
                        $task_checklists = CheckList::where('task_id', $task->id)->get();
                        foreach ($task_checklists as $task_checklist) {
                            $checklist               = new CheckList();
                            $checklist['name']       = $task_checklist->name;
                            $checklist['created_by'] = $task_checklist->created_by;
                            $checklist['task_id']    = $project_task->id;
                            $checklist['status']     = $task_checklist->status;
                            $checklist->save();
                        }

                    }
                    if (in_array("task_files", $request->task)) {
                        $task_files = TaskFile::where('task_id', $task->id)->get();
                        foreach ($task_files as $task_file) {
                            $file = new TaskFile();
                            $file['file']       = $task_file->file;
                            $file['name']       = $task_file->name;
                            $file['extension']  = $task_file->extension;
                            $file['file_size']  = $task_file->file_size;
                            $file['created_by'] = $task_file->created_by;
                            $file['task_id']    = $project_task->id;
                            $file['user_type']  = $task_file->user_type;
                            $file->save();
                        }
                    }
                }
            }

            if (isset($request->bug) && in_array("bug", $request->bug)) {
                $bugs = Bug::where('project_id', $project->id)->get();
                foreach ($bugs as $bug) {
                    $project_bug                = new Bug();
                    $project_bug['title']       = $bug->title;
                    $project_bug['bug_id']      = $bug->bug_id;
                    $project_bug['priority']    = $bug->priority;
                    $project_bug['description'] = $bug->description;
                    $project_bug['start_date']  = $bug->start_date;
                    $project_bug['due_date']    = $bug->due_date;
                    $project_bug['assign_to']   = $bug->assign_to;
                    $project_bug['project_id']  = $duplicate->id;
                    $project_bug['status']      = $bug->status;
                    $project_bug['order']       = $bug->order;
                    $project_bug['created_by']  = $bug->created_by;
                    $project_bug->save();

                    if (in_array("bug_comment", $request->bug)) {
                        $bug_comments = BugComment::where('bug_id', $bug->id)->get();

                        foreach ($bug_comments as $bug_comment) {
                            $bugcomment               = new BugComment();
                            $bugcomment['comment']    = $bug_comment->comment;
                            $bugcomment['created_by'] = $bug_comment->created_by;
                            $bugcomment['bug_id']     = $project_bug->id;
                            $bugcomment['user_type']  = $bug_comment->user_type;
                            $bugcomment->save();
                        }

                    }
                    if (in_array("bug_files", $request->bug)) {
                        $bug_files = BugFile::where('bug_id', $bug->id)->get();
                        foreach ($bug_files as $bug_file) {
                            $bugfile               = new BugFile();
                            $bugfile['file']       = $bug_file->file;
                            $bugfile['name']       = $bug_file->name;
                            $bugfile['extension']  = $bug_file->extension;
                            $bugfile['file_size']  = $bug_file->file_size;
                            $bugfile['created_by'] = $bug_file->created_by;
                            $bugfile['bug_id']     = $project_bug->id;
                            $bugfile['user_type']  = $bug_file->user_type;
                            $bugfile->save();
                        }
                    }
                }
            }
            if (isset($request->milestone) && in_array("milestone", $request->milestone)) {
                $milestones = Milestone::where('project_id', $project->id)->get();
                foreach ($milestones as $milestone) {
                    $post                = new Milestone();
                    $post['project_id']  = $duplicate->id;
                    $post['title']       = $milestone->title;
                    $post['status']      = $milestone->status;
                    $post['cost']        = $milestone->cost;
                    $post['description'] = $milestone->summary;
                    $post['progress']    = $milestone->progress;
                    $post['start_date']  = $milestone->start_date;
                    $post['due_date']    = $milestone->end_date;
                    $post->save();
                }
            }
            if (isset($request->project_file) && in_array("project_file", $request->project_file)) {
                $project_files = ProjectFile::where('project_id', $project->id)->get();

                foreach ($project_files as $project_file) {
                    $ProjectFile               = new ProjectFile();
                    $ProjectFile['project_id'] = $duplicate->id;
                    $ProjectFile['file_name']  = $project_file->file_name;
                    $ProjectFile['file_path']  = $project_file->file_path;
                    $ProjectFile->save();
                }
            }
            if (isset($request->activity) && in_array('activity', $request->activity)) {

                $where_in_array = [];
                if (isset($request->milestone) && in_array("milestone", $request->milestone)) {
                    array_push($where_in_array, "Create Milestone");
                }
                if (isset($request->task) && in_array("task", $request->task)) {
                    array_push($where_in_array, "Create Task", "Move");
                }
                if (isset($request->bug) && in_array("bug", $request->bug)) {
                    array_push($where_in_array, "Create Bug", "Move Bug");
                }
                if (isset($request->client) && in_array("client", $request->client)) {
                    array_push($where_in_array, "Share with Client");
                }
                if (isset($request->user) && in_array("user", $request->user)) {
                    array_push($where_in_array, "Invite User");
                }
                if (isset($request->project_file) && in_array("project_file", $request->project_file)) {
                    array_push($where_in_array, "Upload File");
                }

                if (count($where_in_array) > 0) {
                    $activities = ActivityLog::where('project_id', $project->id)->whereIn('log_type', $where_in_array)->get();
                    foreach ($activities as $activity) {
                        $activitylog               = new ActivityLog();
                        $activitylog['user_id']    = $activity->user_id;
                        $activitylog['project_id'] = $duplicate->id;
                        $activitylog['log_type']   = $activity->log_type;
                        $activitylog['remark']     = $activity->remark;
                        $activitylog->save();
                    }
                }
            }
            return redirect()->back()->with('success', 'Project Created Successfully');
        } else {
            return redirect()->back()->with('error', 'permission Denied');
        }

    }

    public function copysetting($id)
    {
        $projectId = $id;
        $pro = Projects::find($id);
        $project = Projects::select('projects.*')->join('userprojects', 'projects.id', '=', 'userprojects.project_id')
                                                 ->where('userprojects.user_id', '=', \Auth::user()->id)
                                                 ->where('projects.id', '=', $projectId)->first();

        $result = json_decode($project->copylinksetting);

        return view('projects.copylink_setting', compact('projectId', 'project', 'result', 'pro'));
    }

    public function copysettingcreate(Request $request, $id)
    {
        $project = Projects::find($id);

        $data                       = [];
        $data['basic_details']      = isset($request->basic_details) ? 'on' : 'off';
        $data['member']             = isset($request->member) ? 'on' : 'off';
        $data['milestone']          = isset($request->milestone) ? 'on' : 'off';
        $data['activity']           = isset($request->activity) ? 'on' : 'off';
        $data['attachment']         = isset($request->attachment) ? 'on' : 'off';
        $data['bug_report']         = isset($request->bug_report) ? 'on' : 'off';
        $data['task']               = isset($request->task) ? 'on' : 'off';
        $data['tracker_details']    = isset($request->tracker_details) ? 'on' : 'off';
        $data['timesheet']          = isset($request->timesheet) ? 'on' : 'off';
        $data['password_protected'] = isset($request->password_protected) ? 'on' : 'off';

        if (isset($request->password_protected) && $request->password_protected == 'on') {
            $project->password = base64_encode($request->password);
        } else {
            $project->password = null;
        }

        $project->copylinksetting = (count($data) > 0) ? json_encode($data) : null;
        $project->save();

        return redirect()->back()->with('success', __('Copy Link Setting Save Successfully!'));
    }
    public function changeLangcopylink($lang)
    {
        \Cookie::queue('LANGUAGE_COPY', $lang, 120);

        return redirect()->back()->with('success', __('Language Change Successfully!'));
    }
    public function projectlink(Request $request, $id)
    {
        $projectId = \Illuminate\Support\Facades\Crypt::decrypt($id);
        $objUser = Auth::user();

        $data                       = [];
        $data['basic_details']      = isset($request->basic_details) ? 'on' : 'off';
        $data['member']             = isset($request->member) ? 'on' : 'off';
        $data['milestone']          = isset($request->milestone) ? 'on' : 'off';
        $data['activity']           = isset($request->activity) ? 'on' : 'off';
        $data['attachment']         = isset($request->attachment) ? 'on' : 'off';
        $data['bug_report']         = isset($request->bug_report) ? 'on' : 'off';
        $data['task']               = isset($request->task) ? 'on' : 'off';
        $data['tracker_details']    = isset($request->tracker_details) ? 'on' : 'off';
        $data['timesheet']          = isset($request->timesheet) ? 'on' : 'off';
        $data['password_protected'] = isset($request->password_protected) ? 'on' : 'off';

        $project = Projects::find($projectId);
        
        if (Auth::user() != null) {
            $objUser = Auth::user();
        } else {
            $objUser = User::where('id', $project->created_by)->first();
        }

        $projects = Projects::select('projects.*')->join('userprojects', 'projects.id', '=', 'userprojects.project_id')->where('userprojects.user_id', '=', $objUser->id)->where('projects.id', '=', $projectId)->first();
        if ($projects) {

            //Basic Details

            $project_status = Projects::$project_status;

            //chartdata
            $chartData = $this->getProjectChart(
                [
                    'project_id' => $id,
                    'duration' => 'week',
                ]
            );

            if (date('Y-m-d') == $project->end_date || date('Y-m-d') >= $project->end_date) {
                $daysleft = 0;
            } else {
                $daysleft = round((((strtotime($project->end_date) - strtotime(date('Y-m-d'))) / 24) / 60) / 60);
            }

            //treckers
            $treckers = TimeTracker::where('project_id', $projectId)->get();
            $timeSheets = Timesheet::where('project_id', $projectId)->with('task')->where('user_id', '=', $objUser->id)->get();

            //taskboard

            if (!empty($project) && $project->created_by == $objUser->id) {
                if ($objUser->type != 'company') {
                    $arrProjectUsers = $project->project_user()->pluck('user_id')->toArray();
                    array_push($arrProjectUsers, $project->client);

                    if (!in_array($objUser->id, $arrProjectUsers)) {
                        return redirect()->back()->with('error', __('Permission denied.'));
                    }
                }

                $stages = Projectstages::where('created_by', '=', $objUser->id)->orderBy('order', 'ASC')->get();
                $permissions = $project->client_project_permission();
                $perArr = (!empty($permissions) ? explode(',', $permissions->permissions) : []);
            }

            //Bug Report

            $bugStatus = BugStatus::where('created_by', '=', $objUser->id)->orderBy('order', 'ASC')->get();

            $project = Projects::find($projectId);

            if (\Session::get('copy_pass_true' . $id) == $project->password . '-' . $id) {
                return view('projects.copylink', compact('data', 'project', 'bugStatus', 'projects', 'stages', 'timeSheets', 'chartData', 'daysleft', 'treckers', 'project_status', 'objUser'));
            } else {
                if (!isset(json_decode($project->copylinksetting)->password_protected) || json_decode($project->copylinksetting)->password_protected != 'on') {
                    return view('projects.copylink', compact('data', 'project', 'bugStatus', 'projects', 'stages', 'timeSheets', 'chartData', 'daysleft', 'treckers', 'project_status', 'objUser'));
                } elseif (isset(json_decode($project->copylinksetting)->password_protected) && json_decode($project->copylinksetting)->password_protected == 'on' && $request->password == base64_decode($project->password)) {
                    \Session::put('copy_pass_true' . $id, $project->password . '-' . $id);
                    return view('projects.copylink', compact('data', 'project', 'bugStatus', 'projects', 'stages', 'timeSheets', 'chartData', 'daysleft', 'treckers', 'project_status', 'objUser'));
                } else {
                    return view('projects.copylink_password', compact('id', 'project'));
                }
            }

            // if(json_decode($project->copylinksetting)->password_protected == 'on')
            // {
            //     if(base64_decode($project->password) == $request->password){
            //         return view('projects.copylink', compact('data','project','bugStatus' ,'projects','stages','timeSheets','chartData', 'daysleft','treckers', 'project_status', 'objUser'));
            //     }
            //     else{
            //         return view('projects.copylink_password', compact('data','project','bugStatus' ,'projects','stages','timeSheets','chartData', 'daysleft','treckers', 'project_status', 'objUser'));
            //     }
            //     // return view('projects.copylink', compact('id' , 'chartData', 'daysleft'));
            // } else{

            //     return view('projects.copylink', compact('data', 'bugStatus' ,'project', 'projects', 'stages','timeSheets','chartData', 'daysleft','treckers', 'project_status', 'objUser'));
            // }

        } else {
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}

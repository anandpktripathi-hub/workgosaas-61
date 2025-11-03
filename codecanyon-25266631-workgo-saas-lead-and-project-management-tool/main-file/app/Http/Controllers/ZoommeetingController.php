<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use App\Models\Userprojects;
use App\Models\User;
use App\Models\Zoommeeting;
use App\Models\UserDefualtView;
use Illuminate\Http\Request;
use App\Traits\ZoomMeetingTrait;
use Spatie\GoogleCalendar\Event;
use Carbon\Carbon;
use App\Models\Utility;



class ZoommeetingController extends Controller
{
    use ZoomMeetingTrait;
    const MEETING_TYPE_INSTANT = 1;
    const MEETING_TYPE_SCHEDULE = 2;
    const MEETING_TYPE_RECURRING = 3;
    const MEETING_TYPE_FIXED_RECURRING_FIXED = 8;
    const MEETING_URL = "https://api.zoom.us/v2/";


    public function index()
    {
        if (\Auth::user()->type == 'client') {
            $meetings = Zoommeeting::where('client_id', \Auth::user()->id)->with('projectName')->get();
        } elseif (\Auth::user()->type != 'company' || \Auth::user()->can('manage zoom meeting')) {
            $userId = \Auth::user()->id;

            $meetings = Zoommeeting::with('projectName')
                ->where(function ($query) use ($userId) {
                    $query->where('employee', '=', $userId)
                        ->orWhereRaw("FIND_IN_SET(?, employee)", [$userId]);
                })
                ->get();
        } else {
            $meetings = Zoommeeting::where('created_by', \Auth::user()->id)->with('projectName')->get();
        }


        $this->statusUpdate();
        return view('zoommeeting.index', compact('meetings'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $setting = utility::settings();
        $project = Projects::where('created_by', \Auth::user()->creatorId())->pluck('name', 'id');

        $employees = User::where('created_by', '=', \Auth::user()->creatorId())->where('type', 'company')->get()->pluck('name', 'id');
        return view('zoommeeting.create', compact('employees', 'project', 'setting'));
    }


    public function store(Request $request)
    {
        if ($this->getToken()) {
            if (\Auth::user()->type == 'company' || \Auth::user()->can('create zoom meeting')) {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'title' => 'required',
                        'project_id' => 'required',
                        'start_date' => 'required',
                        'employee' => 'required',
                    ]
                );
                if ($validator->fails()) {
                    $messages = $validator->getMessageBag();

                    return redirect()->route('zoommeeting.index')->with('error', $messages->first());
                }

                $data['title'] = $request->title;
                $data['start_time'] = date('y:m:d H:i:s', strtotime($request->start_date));
                $data['duration'] = (int) $request->duration;
                $data['password'] = $request->password;
                $data['host_video'] = 0;
                $data['participant_video'] = 0;

                try {
                    $meeting_create = $this->createmitting($data);


                    \Log::info('Meeting');
                    \Log::info((array) $meeting_create);

                    if (isset($meeting_create['success']) && $meeting_create['success'] == true) {

                        $meeting_id = isset($meeting_create['data']['id']) ? $meeting_create['data']['id'] : 0;
                        $start_url = isset($meeting_create['data']['start_url']) ? $meeting_create['data']['start_url'] : '';
                        $join_url = isset($meeting_create['data']['join_url']) ? $meeting_create['data']['join_url'] : '';
                        $status = isset($meeting_create['data']['status']) ? $meeting_create['data']['status'] : '';
                        $client_id = 0;

                        if ($request->client_id == 1) {
                            $client = Projects::where('id', $request->project_id)->first();
                            $client_id = $client->client;
                        }

                        $zoommeeting = new Zoommeeting();
                        $zoommeeting->title = $request->title;
                        $zoommeeting->meeting_id = $meeting_id;
                        $zoommeeting->project_id = $request->project_id;
                        $zoommeeting->employee = implode(',', $request->employee);
                        $zoommeeting->start_date = date('y:m:d H:i:s', strtotime($request->start_date));
                        $zoommeeting->duration = $request->duration;
                        $zoommeeting->start_url = $start_url;
                        $zoommeeting->client_id = $client_id;
                        $zoommeeting->join_url = $join_url;
                        $zoommeeting->status = $status;
                        $zoommeeting->created_by = \Auth::user()->creatorId();
                        if ($request->get('is_check') == '1') {

                            $type = 'zoom_meeting';
                            Utility::addCalendarData($request, $type);
                        }
                        $zoommeeting->save();

                        return redirect()->route('zoommeeting.index')->with('success', __('Zoom Meeting successfully created.'));
                    } else {
                        return redirect()->back()->with('error', __('Meeting not created.'));
                    }
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', __('Something went Wrong.'));
                }
            }
        }
        return redirect()->route('zoommeeting.index')->with('error', __('Zoom Api setting.'));
    }



    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Zoommeeting  $zoommeeting
     * @return \Illuminate\Http\Response
     */
    public function show(Zoommeeting $zoommeeting)
    {
        if ($zoommeeting->created_by == \Auth::user()->creatorId()) {

            return view('zoommeeting.show', compact('zoommeeting'));
        } else {
            return redirect()->back()->with('error', 'permission Denied');
        }
    }


    public function edit(Zoommeeting $zoommeeting)
    {
        //
        $created_by = Auth::user()->creatorId();
        $employee_option = User::where('created_by', $created_by)->pluck('name', 'id');
        return view('zoom_meeting.edit', compact('employee_option', 'ZoomMeeting'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Zoommeeting  $zoommeeting
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Zoommeeting $zoommeeting)
    {
        //
        $created_by = Auth::user()->creatorId();
        $validator = \Validator::make(
            $request->all(),
            [
                'title' => 'required',
                'user_id' => 'required',
                // 'password' => 'required',
                'start_date' => 'required',
                'duration' => 'required',
            ]
        );
        if ($validator->fails()) {
            $messages = $validator->getMessageBag();
            return redirect()->back()->with('error', $messages->first());
        }
        $ZoomMeeting = new ZoomMeeting();
        $ZoomMeeting->title = $request->title;
        $ZoomMeeting->user_id = $request->user_id;
        $ZoomMeeting->password = $request->password;
        $ZoomMeeting->start_date = $request->start_date;
        $ZoomMeeting->duration = $request->duration;
        $ZoomMeeting->created_by = $created_by;
        $ZoomMeeting->save();
        return redirect()->back()->with('success', __('Zoom Meeting update Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Zoommeeting  $zoommeeting
     * @return \Illuminate\Http\Response
     */
    public function destroy(Zoommeeting $zoommeeting)
    {
        $zoommeeting->delete();
        // $event->delete();

        return redirect()->route('zoommeeting.index')->with('success', __('Meeting successfully deleted.'));
    }

    public function projectwiseuser($id)
    {

        // $project = Userprojects::where('id',$id)->first();

        // $user = [];
        // if(!is_null($project)){
        //     $user = $project->project_users()->pluck('name','id');

        // }
        // return response()->json($user);

        $projects = Userprojects::select('user_id')->where('project_id', $id)->get();

        $users = [];
        foreach ($projects as $key => $value) {
            $user = User::select('id', 'name')->where('id', $value->user_id)->first();
            $users1['id'] = $user->id;
            $users1['name'] = $user->name;
            $users[] = $users1;
        }

        return \Response::json($users);
    }

    public function calendar(Request $request)
    {
        $setting = Utility::settings();
        if ($request->get('is_live') == 'live') {

            $type = 'zoom_meeting';
            $arrayJson = Utility::getCalendarData($type);

            return $arrayJson;
        } elseif ($request->get('is_live') == 'local') {

            $meetings = Zoommeeting::where('created_by', '=', \Auth::user()->creatorId())->get();
            $arrMeeting = [];
            foreach ($meetings as $meeting) {
                $arr['id'] = $meeting['id'];
                $arr['title'] = $meeting['title'];
                $arr['meeting_id'] = $meeting['meeting_id'];
                $arr['start'] = $meeting['start_date'];
                $arr['duration'] = $meeting['duration'];
                $arr['start_url'] = $meeting['start_url'];
                $arr['className'] = 'event-info';
                $arr['url'] = route('zoommeeting.show', $meeting['id']);
                $arrMeeting[] = $arr;
            }
            $calandar = array_merge($arrMeeting);
            $calandar = str_replace('"[', '[', str_replace(']"', ']', json_encode($calandar)));

            $defualtView = new UserDefualtView();
            $defualtView->route = \Request::route()->getName();
            $defualtView->module = 'Zoom Meeting';
            $defualtView->view = 'calendar';
            User::userDefualtView($defualtView);
            return $arrMeeting;
        } else {

            $meetings = Zoommeeting::where('created_by', '=', \Auth::user()->creatorId())->get();
            $arrMeeting = [];
            foreach ($meetings as $meeting) {
                $arr['id'] = $meeting['id'];
                $arr['title'] = $meeting['title'];
                $arr['meeting_id'] = $meeting['meeting_id'];
                $arr['start'] = $meeting['start_date'];
                $arr['duration'] = $meeting['duration'];
                $arr['start_url'] = $meeting['start_url'];
                $arr['className'] = 'event-info';
                $arr['url'] = route('zoommeeting.show', $meeting['id']);
                $arrMeeting[] = $arr;
            }
            $calandar = array_merge($arrMeeting);
            $calandar = str_replace('"[', '[', str_replace(']"', ']', json_encode($calandar)));

            $defualtView = new UserDefualtView();
            $defualtView->route = \Request::route()->getName();
            $defualtView->module = 'Zoom Meeting';
            $defualtView->view = 'calendar';
            User::userDefualtView($defualtView);
            return view('zoommeeting.calender', compact('calandar', 'setting'));
        }
    }

    public function statusUpdate()
    {
        $meetings = ZoomMeeting::where('created_by', \Auth::user()->id)->pluck('meeting_id');
        foreach ($meetings as $meeting) {
            $data = $this->get($meeting);
            if (isset($data['data']) && !empty($data['data'])) {
                $meeting = ZoomMeeting::where('meeting_id', $meeting)->update(['status' => $data['data']['status']]);
            }
        }
    }

    public function get_event_data(Request $request)
    {
        $arrayJson = [];
        if ($request->get('calender_type') == 'goggle_calender') {
            $type = 'zoom_meeting';
            $arrayJson = Utility::getCalendarData($type);
        } else {
            $data = Zoommeeting::get();


            foreach ($data as $val) {

                $end_date = date_create($val->end_date);
                date_add($end_date, date_interval_create_from_date_string("1 days"));
                $arrayJson[] = [
                    "id" => $val->id,
                    "title" => $val->title,
                    "start" => $val->start_date,
                    "end" => date_format($end_date, "Y-m-d H:i:s"),
                    "className" => $val->color,
                    //                    "textColor" => '#FFF',
                    "allDay" => true,
                ];
            }
        }

        return $arrayJson;
    }
}

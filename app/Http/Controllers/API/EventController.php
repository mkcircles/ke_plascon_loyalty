<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Customer;
use App\Models\EventAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class EventController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $events = Event::withCount('attendees')->orderBy('start_date', 'desc')->paginate(10);
        return $this->sendResponse($events, 'Events retrieved successfully.');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'venue' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            Log::error($validator->errors());
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $event = Event::create($request->all());

        return $this->sendResponse($event, 'Event created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $event = Event::with('attendees')->find($id);

        if (is_null($event)) {
            return $this->sendError('Event not found.');
        }

        return $this->sendResponse($event, 'Event retrieved successfully.');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $input = $request->all();

        $validator = Validator::make($input, [
            'name' => 'sometimes|required|string|max:255',
            'venue' => 'sometimes|required|string|max:255',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'status' => 'sometimes|required|in:upcoming,ongoing,completed,cancelled',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $event = Event::find($id);

        if (is_null($event)) {
            return $this->sendError('Event not found.');
        }

        $event->update($input);

        $event->load('attendees');

        return $this->sendResponse($event, 'Event updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $event = Event::find($id);

        if (is_null($event)) {
            return $this->sendError('Event not found.');
        }

        if (in_array($event->status, ['ongoing', 'completed'])) {
            return $this->sendError('Cannot delete an ongoing or completed event.');
        }

        $event->delete();

        return $this->sendResponse([], 'Event deleted successfully.');
    }

    public function searchCustomers(Request $request)
    {
        $query = $request->get('query');

        if (empty($query)) {
            return $this->sendResponse([], 'No customers found.');
        }

        $customers = Customer::where('name', 'like', "%{$query}%")
            ->orWhere('msisdn', 'like', "%{$query}%")
            ->limit(20)
            ->get();

        return $this->sendResponse($customers, 'Customers retrieved successfully.');
    }

    public function markAttendance(Request $request, $eventId)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'status' => 'required|in:registered,attended,cancelled',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $event = Event::find($eventId);

        if (is_null($event)) {
            return $this->sendError('Event not found.');
        }

        if (in_array($event->status, ['completed', 'cancelled'])) {
            return $this->sendError('Cannot change attendance for closed events.');
        }

        // Check if attendance record exists
        $attendance = EventAttendance::where('event_id', $eventId)
            ->where('customer_id', $request->customer_id)
            ->first();

        if ($request->status === 'cancelled') {
            $event->attendees()->detach($request->customer_id);
            $message = 'Attendance removed successfully.';
        } elseif ($attendance) {
            $attendance->update(['status' => $request->status]);
            $message = 'Attendance updated successfully.';
        } else {
            $event->attendees()->attach($request->customer_id, ['status' => $request->status]);
            $message = 'Customer added to event successfully.';
        }

        // Return updated attendees list to refresh UI
        $event->load('attendees');

        return $this->sendResponse($event, $message);
    }
    public function attendanceReport(Event $event)
    {
        $filename = 'attendance-report-' . $event->id . '-' . date('Y-m-d') . '.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['Name', 'Phone', 'Location', 'Status', 'Check-in Time'];

        $callback = function () use ($event, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($event->attendees as $attendee) {
                $row['Name'] = $attendee->name;
                $row['Phone'] = $attendee->msisdn;
                $row['Location'] = $attendee->location;
                $row['Status'] = ucfirst($attendee->pivot->status);
                $row['Check-in Time'] = $attendee->pivot->created_at->format('Y-m-d H:i:s');

                fputcsv($file, array($row['Name'], $row['Phone'], $row['Location'], $row['Status'], $row['Check-in Time']));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

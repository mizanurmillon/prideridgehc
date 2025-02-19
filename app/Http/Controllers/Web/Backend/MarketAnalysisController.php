<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\MarketAnalysis;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MarketAnalysisController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = MarketAnalysis::latest()->get();

            return DataTables::of($data)

                ->addIndexColumn()

                ->addColumn('action', function ($data) {

                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('market.analysis.edit', ['id' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('backend.layouts.market_analysis.index');
    }

    public function create()
    {
        return view('backend.layouts.market_analysis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'month' => 'required',
            'average_property_value' => 'required|numeric',
            'profit' => 'required|numeric',
        ]);

       try {
            MarketAnalysis::create([
               'month' => $request->month,
               'average_property_value' => $request->average_property_value,
               'profit' => $request->profit,
            ]);
           return redirect()->route('market.analysis.index')->with('success', 'Market Analysis created successfully');
       }catch (\Exception $e) {
           return redirect()->back()->with('error', $e->getMessage());
       }
    }

    public function edit($id)
    {
        $marketAnalysis = MarketAnalysis::find($id);
        return view('backend.layouts.market_analysis.edit', compact('marketAnalysis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'month' => 'required',
            'average_property_value' => 'required|numeric',
            'profit' => 'required',
        ]);

        try {
            $marketAnalysis = MarketAnalysis::find($id);
            $marketAnalysis->month = $request->month;
            $marketAnalysis->average_property_value = $request->average_property_value;
            $marketAnalysis->profit = $request->profit;
            $marketAnalysis->save();
            return redirect()->route('market.analysis.index')->with('success', 'Market Analysis updated successfully');
        }catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            MarketAnalysis::findOrFail($id)->delete();
            return response()->json([
               'success' => true,
               'message' => 'Market Analysis deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}

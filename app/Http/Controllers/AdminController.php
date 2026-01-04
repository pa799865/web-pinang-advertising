<?php

namespace App\Http\Controllers;

use App\Models\PricingCard;
use App\Models\PricingList;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function tambahCard(Request $request) {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'number' => 'required|numeric',
        ]);

        $pricingCard = new PricingCard();
        $pricingCard->title = $validatedData['title'];
        $pricingCard->price = $validatedData['number'];
        $pricingCard->save();

        return redirect()->route('admin.index');
    }
    public function editCardForm($id) {
        $pc = PricingCard::with('pricingLists')->findOrFail($id);
        return view('admin.edit_card', compact('pc'));
    }

    public function editCard(Request $request, $id) {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'number' => 'required|numeric',
        ]);

        $pricingCard = PricingCard::findOrFail($id);
        $pricingCard->title = $validatedData['title'];
        $pricingCard->price = $validatedData['number'];
        $pricingCard->save();

        return redirect()->route('admin.index');
    }
    public function hapusCard($id) {
        $pricingCard = PricingCard::findOrFail($id);
        $pricingCard->delete();

        return redirect()->route('admin.index');
    }

    public function tambahList(Request $request) {
        $validatedData = $request->validate([
            'card_id' => 'required|exists:pricing_cards,id',
            'item' => 'required|string|max:255',
        ]);

        $pricingCard = PricingCard::findOrFail($validatedData['card_id']);
        $pricingCard->pricingLists()->create([
            'pricing_card_id' => $validatedData['card_id'],
            'list_item' => $validatedData['item'],
        ]);

        return redirect()->route('admin.index');
    }

    public function editListForm($id) {
        $pc = PricingCard::with('pricingLists')->findOrFail($id);
        $allPcs = PricingCard::with('pricingLists')->get();
        return view('admin.edit_list', compact('pc', 'allPcs'));
    }

    public function editList(Request $request, $id) {
        $validatedData = $request->validate([
            'card_id' => 'required|exists:pricing_cards,id',
            'list_item' => 'required|string|max:255',
        ]);

        $pricingList = PricingList::findOrFail($id);
        $pricingList->pricing_card_id = $validatedData['card_id'];
        $pricingList->list_item = $validatedData['list_item'];
        $pricingList->save();

        return redirect()->route('admin.index');
 
    }

    public function hapusList($id) {
        $pricingList = PricingList::findOrFail($id);
        $pricingList->delete();

        return redirect()->route('admin.index');
    }
}
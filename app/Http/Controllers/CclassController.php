<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCclassRequest;
use App\Http\Requests\UpdateCclassRequest;
use App\Repositories\CclassRepository;
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Response;

class CclassController extends AppBaseController
{
    /** @var CclassRepository $cclassRepository*/
    private $cclassRepository;

    public function __construct(CclassRepository $cclassRepo)
    {
        $this->cclassRepository = $cclassRepo;
    }

    /**
     * Display a listing of the Cclass.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $cclasses = $this->cclassRepository->all();

        return view('cclasses.index')
            ->with('cclasses', $cclasses);
    }

    /**
     * Show the form for creating a new Cclass.
     *
     * @return Response
     */
    public function create()
    {
        return view('cclasses.create');
    }

    /**
     * Store a newly created Cclass in storage.
     *
     * @param CreateCclassRequest $request
     *
     * @return Response
     */
    public function store(CreateCclassRequest $request)
    {
        $input = $request->all();

        $cclass = $this->cclassRepository->create($input);

        Flash::success('Cclass saved successfully.');

        return redirect(route('cclasses.index'));
    }

    /**
     * Display the specified Cclass.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $cclass = $this->cclassRepository->find($id);

        if (empty($cclass)) {
            Flash::error('Cclass not found');

            return redirect(route('cclasses.index'));
        }

        return view('cclasses.show')->with('cclass', $cclass);
    }

    /**
     * Show the form for editing the specified Cclass.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $cclass = $this->cclassRepository->find($id);

        if (empty($cclass)) {
            Flash::error('Cclass not found');

            return redirect(route('cclasses.index'));
        }

        return view('cclasses.edit')->with('cclass', $cclass);
    }

    /**
     * Update the specified Cclass in storage.
     *
     * @param int $id
     * @param UpdateCclassRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateCclassRequest $request)
    {
        $cclass = $this->cclassRepository->find($id);

        if (empty($cclass)) {
            Flash::error('Cclass not found');

            return redirect(route('cclasses.index'));
        }

        $cclass = $this->cclassRepository->update($request->all(), $id);

        Flash::success('Cclass updated successfully.');

        return redirect(route('cclasses.index'));
    }

    /**
     * Remove the specified Cclass from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $cclass = $this->cclassRepository->find($id);

        if (empty($cclass)) {
            Flash::error('Cclass not found');

            return redirect(route('cclasses.index'));
        }

        $this->cclassRepository->delete($id);

        Flash::success('Cclass deleted successfully.');

        return redirect(route('cclasses.index'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateFalcultyRequest;
use App\Http\Requests\UpdateFalcultyRequest;
use App\Repositories\FalcultyRepository;
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Response;

class FalcultyController extends AppBaseController
{
    /** @var FalcultyRepository $falcultyRepository*/
    private $falcultyRepository;

    public function __construct(FalcultyRepository $falcultyRepo)
    {
        $this->falcultyRepository = $falcultyRepo;
    }

    /**
     * Display a listing of the Falculty.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $falculties = $this->falcultyRepository->all();

        return view('falculties.index')
            ->with('falculties', $falculties);
    }

    /**
     * Show the form for creating a new Falculty.
     *
     * @return Response
     */
    public function create()
    {
        return view('falculties.create');
    }

    /**
     * Store a newly created Falculty in storage.
     *
     * @param CreateFalcultyRequest $request
     *
     * @return Response
     */
    public function store(CreateFalcultyRequest $request)
    {
        $input = $request->all();

        $falculty = $this->falcultyRepository->create($input);

        Flash::success('Falculty saved successfully.');

        return redirect(route('falculties.index'));
    }

    /**
     * Display the specified Falculty.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $falculty = $this->falcultyRepository->find($id);

        if (empty($falculty)) {
            Flash::error('Falculty not found');

            return redirect(route('falculties.index'));
        }

        return view('falculties.show')->with('falculty', $falculty);
    }

    /**
     * Show the form for editing the specified Falculty.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $falculty = $this->falcultyRepository->find($id);

        if (empty($falculty)) {
            Flash::error('Falculty not found');

            return redirect(route('falculties.index'));
        }

        return view('falculties.edit')->with('falculty', $falculty);
    }

    /**
     * Update the specified Falculty in storage.
     *
     * @param int $id
     * @param UpdateFalcultyRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateFalcultyRequest $request)
    {
        $falculty = $this->falcultyRepository->find($id);

        if (empty($falculty)) {
            Flash::error('Falculty not found');

            return redirect(route('falculties.index'));
        }

        $falculty = $this->falcultyRepository->update($request->all(), $id);

        Flash::success('Falculty updated successfully.');

        return redirect(route('falculties.index'));
    }

    /**
     * Remove the specified Falculty from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $falculty = $this->falcultyRepository->find($id);

        if (empty($falculty)) {
            Flash::error('Falculty not found');

            return redirect(route('falculties.index'));
        }

        $this->falcultyRepository->delete($id);

        Flash::success('Falculty deleted successfully.');

        return redirect(route('falculties.index'));
    }
}

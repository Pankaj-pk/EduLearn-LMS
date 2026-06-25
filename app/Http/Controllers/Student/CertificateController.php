<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller 
{
    public function index() 
    {
        $certificates = Certificate::where('user_id', auth()->id())->with('course')->latest()->get();
        return view('student.certificates.index', compact('certificates'));
    }

    public function generate($courseId) 
    {
        $user = auth()->user();

        // Plan check: Certificate only for Basic/Pro/Enterprise
        if (!$user->canGetCertificate()) {
            return back()->with('error', 'Certificate only available for Basic, Pro, and Enterprise plans. Please upgrade your plan.');
        }

        if ($user->getCourseProgress($courseId) < 100) {
            return back()->with('error', 'Complete the course first.');
        }

        Certificate::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $courseId],
            ['certificate_uid' => 'CERT-' . strtoupper(substr(md5(uniqid()), 0, 8)) . '-' . date('Y')]
        );
        
        return redirect()->route('student.certificates.index')->with('success', 'Certificate generated!');
    }

    public function download($id) 
    {
        $cert = Certificate::where('user_id', auth()->id())->with(['user', 'course'])->findOrFail($id);
        
        // Only Pro and Enterprise can download PDF
        if (!auth()->user()->canDownloadCertificate()) {
            return redirect()->route('student.certificates.index')
                ->with('error', 'Downloading certificates is available only for Pro and Enterprise plans. Please upgrade to download.');
        }
        
        return view('student.certificates.download', compact('cert'));
    }
}
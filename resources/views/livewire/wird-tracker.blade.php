<div class="max-w-6xl mx-auto p-6 bg-emerald-50/50 rounded-2xl shadow-xl border border-emerald-100 backdrop-blur-sm" dir="rtl">
    <!-- Spiritual Header (from image) -->
    <div class="text-center mb-8 border-b-2 border-emerald-200 pb-6">
        <div class="text-emerald-800 font-arabic text-lg md:text-xl mb-2">كيف حالك مع رمضان؟</div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-[10px] md:text-xs text-emerald-700 font-medium">
            <div class="border border-emerald-200 p-2 rounded bg-white/50">استشعار نصر الله</div>
            <div class="border border-emerald-200 p-2 rounded bg-white/50">التفكر فيما تقول أو تسمع</div>
            <div class="border border-emerald-200 p-2 rounded bg-white/50">التوبة والمحاسبة</div>
            <div class="border border-emerald-200 p-2 rounded bg-white/50">استحضار الموت</div>
        </div>
        <div class="mt-6 text-emerald-900 font-arabic text-xl md:text-2xl font-bold">باسم الله الرحمن الرحيم</div>
        <div class="text-emerald-700 font-arabic mt-1 text-sm md:text-base">رب يسر وأعن وبارك وتمم بخير يا كريم</div>
        <div class="mt-3 text-emerald-800 font-arabic italic text-xs md:text-sm bg-emerald-100/30 py-1 px-4 rounded-full inline-block">( قد أفلح من زكاها وقد خاب من دساها )</div>
    </div>


    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-emerald-900 font-arabic">متابعة الأوراد</h2>
            <div class="text-emerald-700 font-medium mt-1 text-sm md:text-base flex items-center">
                {{ now()->translatedFormat('l، d F Y') }}
                @if($isTodayFinished)
                    <span class="mr-3 px-2 py-0.5 bg-emerald-600 text-white text-[10px] rounded-full font-bold animate-pulse">يوم مكتمل ✓</span>
                @endif
            </div>
        </div>
        <div class="flex flex-wrap justify-center gap-2">
            @if($viewMode === 'day' && !$isTodayFinished)
                <button wire:click="finishDay" 
                        onclick="confirm('هل أنت متأكد من إنهاء ورد اليوم؟ لن تتمكن من التعديل بعد ذلك.') || event.stopImmediatePropagation()"
                        class="px-4 py-2 rounded-lg font-bold text-sm bg-amber-500 text-black hover:bg-amber-600 transition-all shadow-md ml-2">
                    إنهاء اليوم
                </button>
            @endif
            <button wire:click="setView('day')" class="px-4 py-2 rounded-lg font-bold text-sm transition-all {{ $viewMode === 'day' ? 'bg-emerald-800 text-black' : 'bg-white text-black border border-emerald-800 hover:bg-emerald-50' }}">
                اليوم
            </button>
            <button wire:click="setView('week')" class="px-4 py-2 rounded-lg font-bold text-sm transition-all {{ $viewMode === 'week' ? 'bg-emerald-800 text-black' : 'bg-white text-black border border-emerald-800 hover:bg-emerald-50' }}">
                الأسبوع
            </button>
            <button wire:click="setView('reports')" class="px-4 py-2 rounded-lg font-bold text-sm transition-all {{ $viewMode === 'reports' ? 'bg-emerald-800 text-black' : 'bg-white text-black border border-emerald-800 hover:bg-emerald-50' }}">
                التقارير
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded relative mb-6 animate-fade-in" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6 animate-bounce" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    @if($viewMode === 'day')
        <div class="space-y-6">
            @foreach($periods as $key => $label)
                @if(isset($groupedWirds[$key]))
                    <div class="bg-white rounded-xl shadow-sm border border-emerald-50 overflow-hidden {{ $isTodayFinished ? 'opacity-75' : '' }}">
                        <div class="bg-emerald-800 px-4 md:px-6 py-3 flex justify-between items-center text-black">
                            <h3 class="text-lg md:text-xl font-bold text-black tracking-wide">{{ $label }}</h3>
                            <div class="flex items-center space-x-reverse space-x-2 md:space-x-3 text-black">
                                <span class="text-black text-xs md:text-sm font-bold">{{ $stats[$key] }}%</span>
                                <div class="w-16 md:w-24 bg-emerald-900/50 rounded-full h-1.5 md:h-2 overflow-hidden">
                                    <div class="bg-emerald-400 h-full transition-all duration-500" style="width: {{ $stats[$key] }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="divide-y divide-emerald-50">
                            @foreach($groupedWirds[$key] as $wird)
                                <div class="flex items-center justify-between px-4 md:px-6 py-4 hover:bg-emerald-50/30 transition-colors">
                                    <div class="flex items-center space-x-reverse space-x-3 md:space-x-4">
                                        <div class="relative flex items-center">
                                            <input type="checkbox" 
                                                   wire:click="toggleWird({{ $wird->id }})"
                                                   {{ (isset($logs[$today]) && $logs[$today]->contains('wird_id', $wird->id)) ? 'checked' : '' }}
                                                   {{ $isTodayFinished ? 'disabled' : '' }}
                                                   class="w-5 h-5 md:w-6 md:h-6 text-emerald-600 border-emerald-300 rounded focus:ring-emerald-500 cursor-pointer transition-all duration-200 ease-in-out {{ $isTodayFinished ? 'cursor-not-allowed' : '' }}">
                                        </div>
                                        <span class="text-base md:text-lg {{ (isset($logs[$today]) && $logs[$today]->contains('wird_id', $wird->id)) ? 'line-through text-emerald-400' : 'text-emerald-900 font-medium' }}">
                                            {{ $wird->title }}
                                        </span>
                                    </div>
                                    @if($wird->user_id)
                                        <span class="text-[10px] md:text-xs px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full font-bold">مخصص</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @elseif($viewMode === 'week')
        <!-- Weekly Table View -->
        <div class="bg-white rounded-xl shadow-md border border-emerald-100 overflow-x-auto overflow-y-hidden">
            <table class="w-full text-right border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-emerald-800 text-black">
                        <th class="p-4 border border-emerald-700 font-arabic text-lg sticky right-0 bg-emerald-800 z-10 text-black">الورد</th>
                        @foreach($weekDates as $dateInfo)
                            <th class="p-4 border border-emerald-700 text-center min-w-[80px]">
                                <div class="text-xs font-bold text-black">{{ $dateInfo['day'] }}</div>
                                <div class="text-[10px] font-normal text-black opacity-70">{{ \Illuminate\Support\Carbon::parse($dateInfo['date'])->format('d/m') }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($periods as $periodKey => $periodLabel)
                        <tr class="bg-emerald-50/50">
                            <td colspan="8" class="p-2 border border-emerald-100 font-bold text-emerald-900 bg-emerald-100/50">{{ $periodLabel }}</td>
                        </tr>
                        @foreach($groupedWirds[$periodKey] ?? [] as $wird)
                            <tr class="hover:bg-emerald-50/20 transition-colors">
                                <td class="p-4 border border-emerald-100 text-emerald-900 font-medium sticky right-0 bg-white z-10">{{ $wird->title }}</td>
                                @foreach($weekDates as $dateInfo)
                                    <td class="p-4 border border-emerald-100 text-center">
                                        <input type="checkbox" 
                                               wire:click="toggleWird({{ $wird->id }}, '{{ $dateInfo['date'] }}')"
                                               {{ (isset($logs[$dateInfo['date']]) && $logs[$dateInfo['date']]->contains('wird_id', $wird->id)) ? 'checked' : '' }}
                                               class="w-5 h-5 text-emerald-600 border-emerald-300 rounded focus:ring-emerald-500 cursor-pointer">
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <!-- Reports View -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-emerald-100 flex flex-col items-center justify-center text-center">
                <h3 class="text-xl font-bold text-emerald-900 mb-6">إجمالي الإنجاز الأسبوعي</h3>
                <div class="relative w-48 h-48">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="96" cy="96" r="88" stroke="currentColor" stroke-width="12" fill="transparent" class="text-emerald-50" />
                        <circle cx="96" cy="96" r="88" stroke="currentColor" stroke-width="12" fill="transparent" 
                                class="text-emerald-600 transition-all duration-1000 ease-out"
                                stroke-dasharray="{{ 2 * pi() * 88 }}"
                                stroke-dashoffset="{{ 2 * pi() * 88 * (1 - $reports['total_avg'] / 100) }}" />
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-4xl font-bold text-emerald-900">{{ $reports['total_avg'] }}%</span>
                    </div>
                </div>
                <div class="mt-4 text-emerald-700 font-bold">
                    تم إنهاء <span class="text-emerald-900 text-xl">{{ $reports['finished_days_count'] }}</span> أيام بالكامل هذا الأسبوع
                </div>
                <p class="mt-2 text-emerald-600 text-sm">بارك الله في همتك، استمر!</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg border border-emerald-100">
                <h3 class="text-xl font-bold text-emerald-900 mb-6">تفاصيل الإنجاز اليومي</h3>
                <div class="space-y-4">
                    @foreach($reports['weekly_daily'] as $dayName => $data)
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="font-bold text-emerald-800 flex items-center">
                                    {{ $dayName }}
                                    @if($data['is_finished'])
                                        <span class="mr-2 text-emerald-600">✓</span>
                                    @endif
                                </span>
                                <span class="text-emerald-600">{{ $data['percentage'] }}%</span>
                            </div>
                            <div class="w-full bg-emerald-50 rounded-full h-3 overflow-hidden border border-emerald-100">
                                <div class="bg-emerald-500 h-full transition-all duration-700 shadow-sm" style="width: {{ $data['percentage'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif


    <!-- Custom Wird Form -->
    <div class="mt-12 bg-white rounded-xl shadow-md border border-emerald-100 p-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-amber-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
        <h3 class="text-2xl font-bold text-emerald-900 border-b border-emerald-100 pb-4 mb-6 relative z-10">إضافة ورد مخصص</h3>
        <form wire:submit.prevent="addCustomWird" class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end relative z-10">
            <div class="md:col-span-1">
                <label for="newWirdTitle" class="block text-sm font-semibold text-emerald-900 mb-2">اسم الورد</label>
                <input type="text" id="newWirdTitle" wire:model="newWirdTitle" 
                       placeholder="مثلاً: قراءة جزء عم"
                       class="w-full rounded-lg border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm">
                @error('newWirdTitle') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-1">
                <label for="newWirdPeriod" class="block text-sm font-semibold text-emerald-900 mb-2">الوقت</label>
                <select id="newWirdPeriod" wire:model="newWirdPeriod" 
                        class="w-full rounded-lg border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm cursor-pointer">
                    @foreach($periods as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                @error('newWirdPeriod') <span class="text-red-500 text-xs mt-1 block font-medium">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-1">
                <button type="submit" 
                        class="w-full bg-amber-500 text-black font-black py-3 px-6 rounded-lg hover:bg-amber-600 transition-all shadow-md active:transform active:scale-95 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                    إضافة ورد
                </button>
            </div>
        </form>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Aref+Ruqaa:wght@400;700&display=swap');
        .font-arabic {
            font-family: 'Amiri', serif;
        }
        .font-calligraphy {
            font-family: 'Aref Ruqaa', serif;
        }
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</div>


   @props(['title', 'description'])

   <div class="flex min-h-[calc(100dvh-4rem)] items-center justify-center px-5">

       <div class="w-full space-y-6 sm:w-[400px]">

           <div class="text-center mb-8">
               <h2 class="text-3xl font-bold mb-4 tracking-tight">{{ $title }}</h2>
               <p class="text-muted-foreground mb-1">{{ $description }}</p>
           </div>

           {{ $slot }}

       </div>
   </div>

// src/app/pipes/decimal-to-hm.pipe.ts
import { Pipe, PipeTransform } from '@angular/core';

@Pipe({
  name: 'decimalToHm',
  standalone: true // This makes it a modern, standalone pipe
})
export class DecimalToHmPipe implements PipeTransform {

  transform(value: number | null | undefined): string {
    if (value === null || value === undefined || isNaN(value)) {
      return '0h 0m';
    }

    // Get the whole number for hours
    const hours = Math.floor(value);
    // Get the fractional part, multiply by 60, and round to get minutes
    const minutes = Math.round((value - hours) * 60);

    return `${hours}h ${minutes}m`;
  }
}
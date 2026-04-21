import { TestBed } from '@angular/core/testing';

import { TimesheetService } from './timesheet';

describe('Timesheet', () => {
  let service: TimesheetService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(TimesheetService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});

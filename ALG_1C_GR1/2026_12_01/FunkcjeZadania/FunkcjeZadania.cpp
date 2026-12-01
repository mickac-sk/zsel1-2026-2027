#include <iostream>
using namespace std;

/*
* Napisz fukcję, która przyjmuje 2 liczby
* całkowite i zwraca ich iloczyn
*/
int iloczyn(int skladnik_a, int skladnik_b) {
    int wynik = skladnik_a * skladnik_b;
    return wynik;
}

int main()
{
    cout << "4 x 8 = " << iloczyn(4, 8) << endl;

    return 0;
}